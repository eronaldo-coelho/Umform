<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormResponse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ResponseController extends Controller
{
    public function index($id)
    {
        $form = Form::with('responses')->where('user_id', auth()->id())->findOrFail($id);
        $responses = $form->responses()->latest()->paginate(10);
        $stats = $this->generateStats($form);

        return view('painel.responses.index', compact('form', 'responses', 'stats'));
    }

    private function generateStats($form)
    {
        $questions = $form->questions;
        $stats = [];

        // iterate through responses in PHP to handle arrays/objects reliably
        $responses = $form->responses ?? collect();

        foreach ($questions as $q) {
            if (!isset($q['type']) || in_array($q['type'], ['header_title', 'header_desc', 'captcha'])) continue;

            if (in_array($q['type'], ['radio', 'select', 'dropdown', 'checkbox', 'selecao_multipla'])) {
                $options = $q['options'] ?? [];
                $counts = [];
                // initialize counts for known option labels
                foreach ($options as $opt) {
                    $label = is_array($opt) ? ($opt['label'] ?? json_encode($opt)) : (string) $opt;
                    $counts[$label] = 0;
                }

                // count occurrences across responses
                foreach ($responses as $resp) {
                    $answers = $resp->answers ?? [];
                    if (!isset($answers[$q['id']])) continue;
                    $val = $answers[$q['id']];
                    if (is_array($val)) {
                        foreach ($val as $v) {
                            $vLabel = is_array($v) ? ($v['label'] ?? json_encode($v)) : (string) $v;
                            if (array_key_exists($vLabel, $counts)) $counts[$vLabel]++;
                            else $counts[$vLabel] = ($counts[$vLabel] ?? 0) + 1;
                        }
                    } else {
                        $vLabel = is_array($val) ? ($val['label'] ?? json_encode($val)) : (string) $val;
                        if (array_key_exists($vLabel, $counts)) $counts[$vLabel]++;
                        else $counts[$vLabel] = ($counts[$vLabel] ?? 0) + 1;
                    }
                }

                $stats[$q['label']] = $counts;
            }
        }

        return $stats;
    }

    public function show($id)
    {
        $response = FormResponse::with('form')->findOrFail($id);
        if($response->form->user_id !== auth()->id()) abort(403);
        
        return view('painel.responses.show', compact('response'));
    }

    public function export($id, $type)
    {
        $form = Form::with('responses')->where('user_id', auth()->id())->findOrFail($id);
        $responses = $form->responses;

        if ($type == 'csv') {
            $fileName = 'respostas_' . $form->id . '.csv';
            $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$fileName"];
            
            $callback = function() use($responses) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Data', 'IP', 'Respostas']);
                foreach ($responses as $row) {
                    fputcsv($file, [$row->created_at, $row->ip_address, json_encode($row->answers)]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
    }

    public function downloadSinglePdf($id)
    {
        $response = FormResponse::with('form')->findOrFail($id);
        if($response->form->user_id !== auth()->id()) abort(403);

        $pdf = Pdf::loadView('painel.responses.pdf', compact('response'));
        return $pdf->download('resposta_'.$id.'.pdf');
    }
}