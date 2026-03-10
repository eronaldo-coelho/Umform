function formBuilder(data, route, token) {
    return {
        questions: data.questions || [],
        activeId: null,
        loading: false,
        lastSaved: 'Aguardando Sincronização',
        formSettings: {
            title: data.title || 'Título do Projeto',
            description: data.description || 'Descrição detalhada do formulário...',
            bg_content: data.bg_content || '#ffffff',
            text_color: data.text_color || '#0f172a',
            card_radius: data.card_radius || '40px',
            card_radius_num: parseInt(data.card_radius) || 40,
            btn_text: data.btn_text || 'Finalizar Agora',
            btn_bg: data.btn_bg || '#4f46e5',
            btn_align: data.btn_align || 'center',
            btn_width: data.btn_width || 'w-full',
            btn_padding: data.btn_padding || 'py-6 px-16 text-lg',
            logo_url: data.logo_url || null,
            notify_email: !!data.notify_email,
            notify_each_response: !!data.notify_each_response,
            notify_daily: !!data.notify_daily,
            notify_weekly: !!data.notify_weekly,
            max_responses: data.max_responses || null,
            end_date: data.end_date || null,
            closed_message: data.closed_message || 'Desculpe, não aceitamos mais envios.'
        },
        init() {
            if (this.questions.length < 2) {
                this.questions = [
                    { id: 1, type: 'header_title', label: this.formSettings.title, style: {} },
                    { id: 2, type: 'header_desc', label: this.formSettings.description },
                    ...this.questions
                ];
            } else {
                const h = this.questions.find(q => q.id === 1);
                if (h && h.style) Object.assign(this.formSettings, h.style);
            }
        },
        addQuestion(type, label) {
            const id = Date.now();
            let config = {
                id, type, label,
                obrigatorio: 0,
                logic_parent: '',
                logic_value: '',
                placeholder: 'Digite sua resposta...',
                options: [],
                columns: [],
                video_url: '',
                image_url: ''
            };
            if (['radio', 'checkbox', 'boolean'].includes(type)) config.options = ['Opção A', 'Opção B'];
            if (type === 'escolha_imagem') config.options = [{ label: 'Imagem 1', url: '' }, { label: 'Imagem 2', url: '' }];
            if (type === 'matriz') { 
                config.options = ['Pergunta 1', 'Pergunta 2']; 
                config.columns = ['Bom', 'Médio', 'Ruim']; 
            }
            if (type === 'tabela') config.columns = ['Produto', 'Quantidade', 'Preço'];
            if (type === 'avaliacao') config.options = [1, 2, 3, 4, 5];
            this.questions.push(config);
            this.activeId = id;
            this.scrollToNew();
        },
        scrollToNew() {
            this.$nextTick(() => {
                const el = document.querySelector('.main-canvas');
                el.scrollTo({ top: el.scrollHeight, behavior: 'smooth' });
            });
        },
        handleFileUpload(event, qId, oIdx = null) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                const target = this.questions.find(q => q.id === qId);
                if (oIdx !== null) target.options[oIdx].url = e.target.result;
                else target.image_url = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        handleLogoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.formSettings.logo_url = e.target.result; };
            reader.readAsDataURL(file);
        },
        removeQuestion(index) {
            if(confirm('Confirmar exclusão?')) {
                this.questions.splice(index, 1);
                this.activeId = null;
            }
        },
        moveUp(index) {
            if (index > 2) {
                [this.questions[index], this.questions[index-1]] = [this.questions[index-1], this.questions[index]];
            }
        },
        moveDown(index) {
            if (index < this.questions.length - 1) {
                [this.questions[index], this.questions[index+1]] = [this.questions[index+1], this.questions[index]];
            }
        },
        async saveForm() {
            this.loading = true;
            this.questions[0].label = this.formSettings.title;
            this.questions[0].style = { ...this.formSettings };
            this.questions[1].label = this.formSettings.description;
            try {
                const response = await fetch(route, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ ...this.formSettings, questions: this.questions })
                });
                const res = await response.json();
                if (res.status === 'success') {
                    this.lastSaved = 'Sincronizado: ' + new Date().toLocaleTimeString('pt-BR');
                }
            } catch (e) {
                console.error(e);
                alert('Erro na comunicação com o banco.');
            }
            this.loading = false;
        }
    };
}