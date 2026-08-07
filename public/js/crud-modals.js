(function () {
    'use strict';

    const CRUD_RE = /\/(?:create|add)$|\/[^/]+\/(?:edit|update|view|details|show)$/i;
    const FULL_PAGE_RE = /^\/(?:reports|posting|beginning-inventory)(?:\/|$)/i;
    const COMPLEX_RE = /^\/(?:purchase-orders|purchase-requisitions|stock-requisitions|stock-issuances|cvouchers|payments|ar-receipts|statements|supplier-invoices|acknowledgement-receipts|books|courses|training-materials)(?:\/|$)/i;

    class CrudModal {
        constructor(kind) {
            this.kind = kind || 'View';
            this.node = null;
            this.frame = null;
            this.lastSrc = '';
            this.returnPath = window.location.pathname;
            this.trigger = null;
        }

        open(url, label, trigger) {
            this.kind = label || this.kind;
            this.returnPath = window.location.pathname;
            this.trigger = trigger || document.activeElement;
            this.ensure();
            this.lastSrc = this.modalUrl(url);
            this.node.classList.add('is-loading');
            this.frame.src = this.lastSrc;
            this.node.querySelector('[data-modal-title]').textContent = this.kind;
            this.node.classList.remove('hidden');
            requestAnimationFrame(() => {
                this.node.classList.add('is-open');
                this.node.querySelector('[data-modal-close]').focus();
            });
            document.documentElement.classList.add('bb-modal-lock');
            document.body.classList.add('bb-modal-lock');
            window.clearTimeout(this.loadingTimer);
            this.loadingTimer = window.setTimeout(() => {
                if (this.node) this.node.classList.remove('is-loading');
            }, 4000);
        }

        close(options) {
            if (!this.node) return;
            this.node.classList.remove('is-open');
            window.setTimeout(() => {
                this.node.classList.add('hidden');
                this.frame.removeAttribute('src');
            }, 180);
            window.clearTimeout(this.loadingTimer);
            document.documentElement.classList.remove('bb-modal-lock');
            document.body.classList.remove('bb-modal-lock');
            if (this.trigger && typeof this.trigger.focus === 'function' && document.contains(this.trigger)) {
                this.trigger.focus({ preventScroll: true });
            }

            if (options && options.refresh) {
                refreshCurrentList(options.message);
            }
        }

        ensure() {
            if (this.node) return;
            const wrap = document.createElement('div');
            wrap.className = 'bb-crud-modal hidden';
            wrap.innerHTML = `
                <div class="bb-crud-modal__backdrop" data-modal-close></div>
                <section class="bb-crud-modal__panel" role="dialog" aria-modal="true" aria-labelledby="bb-crud-modal-title">
                    <header class="bb-crud-modal__header">
                        <h2 id="bb-crud-modal-title" data-modal-title>Record</h2>
                        <button type="button" class="bb-crud-modal__close" data-modal-close aria-label="Close modal">&times;</button>
                    </header>
                    <div class="bb-crud-modal__loading" role="status">Loading...</div>
                    <iframe class="bb-crud-modal__frame" title="Record dialog"></iframe>
                </section>`;
            document.body.appendChild(wrap);
            this.node = wrap;
            this.frame = wrap.querySelector('iframe');
            wrap.addEventListener('click', (event) => {
                if (event.target.closest('[data-modal-close]')) this.close();
            });
            this.frame.addEventListener('load', () => this.onFrameLoad());
        }

        modalUrl(url) {
            const next = new URL(url, window.location.origin);
            next.searchParams.set('modal', '1');
            return next.toString();
        }

        onFrameLoad() {
            window.clearTimeout(this.loadingTimer);
            if (this.node) this.node.classList.remove('is-loading');
            let doc;
            try {
                doc = this.frame.contentDocument;
            } catch (error) {
                return;
            }
            if (!doc || !this.frame.contentWindow) return;

            const current = new URL(this.frame.contentWindow.location.href);
            if (current.origin !== window.location.origin) return;

            const success = doc.querySelector('.text-emerald-700')?.textContent?.trim();
            const error = doc.querySelector('.text-rose-700')?.textContent?.trim();
            const completed = current.pathname === this.returnPath || (!CRUD_RE.test(current.pathname) && current.searchParams.get('modal') !== '1' && current.pathname !== new URL(this.lastSrc).pathname);

            if (success && completed) {
                this.close({ refresh: true, message: success });
                return;
            }

            if (error && completed) {
                this.close({ refresh: true, message: error });
            }
        }
    }

    class CreateModal extends CrudModal {
        constructor() { super('Create'); }
    }
    class EditModal extends CrudModal {
        constructor() { super('Edit'); }
    }
    class ViewModal extends CrudModal {
        constructor() { super('View'); }
    }

    const modals = {
        create: new CreateModal(),
        edit: new EditModal(),
        view: new ViewModal()
    };

const confirmDialog = {
        node: null,
        form: null,
        trigger: null,
        tone: 'danger',
        ensure() {
            if (this.node) return;
            const wrap = document.createElement('div');
            wrap.className = 'bb-confirm-modal hidden';
            wrap.innerHTML = `
                <div class="bb-confirm-modal__backdrop" data-confirm-cancel></div>
                <section class="bb-confirm-modal__panel" role="dialog" aria-modal="true" aria-labelledby="bb-confirm-title">
                    <header class="bb-confirm-modal__header">
                        <h2 id="bb-confirm-title" data-confirm-title>Confirm Action</h2>
                        <button type="button" class="bb-crud-modal__close" data-confirm-cancel aria-label="Close dialog">&times;</button>
                    </header>
                    <div class="bb-confirm-modal__body">
                        <p data-confirm-message>Are you sure?</p>
                    </div>
                    <footer class="bb-confirm-modal__footer">
                        <button type="button" class="bb-secondary-action" data-confirm-cancel>Cancel</button>
                        <button type="button" class="bb-danger-action" data-confirm-submit>Confirm</button>
                    </footer>
                </section>`;
            document.body.appendChild(wrap);
            this.node = wrap;
            wrap.addEventListener('click', (event) => {
                if (event.target.closest('[data-confirm-cancel]')) this.close();
                if (event.target.closest('[data-confirm-submit]')) this.submit();
            });
        },
        open(form, options) {
            options = options || {};
            this.ensure();
            this.form = form;
            this.trigger = options.trigger || document.activeElement;
            this.tone = options.tone || 'danger';

            const panel = this.node.querySelector('.bb-confirm-modal__panel');
            panel.classList.toggle('bb-confirm-modal__panel--primary', this.tone === 'primary');

            this.node.querySelector('[data-confirm-title]').textContent = options.title || (this.tone === 'primary' ? 'Confirm Action' : 'Delete Record');
            this.node.querySelector('[data-confirm-message]').textContent = options.message || 'Are you sure?';

            const submitBtn = this.node.querySelector('[data-confirm-submit]');
            submitBtn.textContent = options.submitText || (this.tone === 'primary' ? 'Confirm' : 'Delete');
            submitBtn.className = this.tone === 'primary' ? 'bb-primary-action' : 'bb-danger-action';

            this.node.classList.remove('hidden');
            requestAnimationFrame(() => {
                this.node.classList.add('is-open');
                submitBtn.focus();
            });
            document.documentElement.classList.add('bb-modal-lock');
            document.body.classList.add('bb-modal-lock');
        },
        close() {
            if (!this.node) return;
            this.node.classList.remove('is-open');
            window.setTimeout(() => this.node.classList.add('hidden'), 180);
            document.documentElement.classList.remove('bb-modal-lock');
            document.body.classList.remove('bb-modal-lock');
            if (this.trigger && typeof this.trigger.focus === 'function' && document.contains(this.trigger)) {
                this.trigger.focus({ preventScroll: true });
            }
        },
        async submit() {
            if (!this.form) return;
            const button = this.node.querySelector('[data-confirm-submit]');
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Processing...';
            try {
                const response = await fetch(this.form.action, {
                    method: this.form.method || 'POST',
                    body: new FormData(this.form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    redirect: 'follow'
                });
                await response.text();
                this.close();
                refreshCurrentList(this.tone === 'primary' ? 'Action completed successfully.' : 'Deleted successfully.');
            } catch (error) {
                showToast('Action failed. Please try again.', 'error');
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        }
    };

    function extractConfirmMessage(form) {
        const inline = form.getAttribute('onsubmit')
            || form.querySelector('[onclick*="confirm"]')?.getAttribute('onclick')
            || '';
        const match = inline.match(/confirm\(['"]([^'"]+)/);
        return match ? match[1] : null;
    }

    function classify(url, anchor) {
        const path = url.pathname;
        if (/\/(?:create|add)$/i.test(path)) return 'create';
        if (/\/[^/]+\/(?:edit|update)$/i.test(path)) return 'edit';
        if (/\/[^/]+\/(?:view|details|show)$/i.test(path)) return 'view';
        if (anchor && /^(view|details|show)$/i.test(anchor.textContent.trim())) return 'view';
        return null;
    }

    function shouldOpenInModal(anchor) {
        if (!anchor || anchor.target || anchor.hasAttribute('download')) return false;
        if (anchor.dataset.fullPage === 'true' || anchor.dataset.modal === 'false') return false;
        const url = new URL(anchor.href, window.location.origin);
        if (url.origin !== window.location.origin) return false;
        if (FULL_PAGE_RE.test(url.pathname)) return false;
        if (COMPLEX_RE.test(url.pathname) && !anchor.dataset.modal) return false;
        return Boolean(classify(url, anchor)) && anchor.closest('#main-content');
    }

    function linkLabel(anchor, kind) {
        const text = anchor.textContent.trim();
        if (/create|new|add/i.test(text)) return 'Create';
        if (/edit|update/i.test(text)) return 'Edit';
        if (/details|view|show/i.test(text)) return 'View';
        return kind.charAt(0).toUpperCase() + kind.slice(1);
    }

    async function refreshCurrentList(message) {
        const scrollY = window.scrollY;
        const activeId = document.activeElement && document.activeElement.id;
        try {
            const response = await fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const html = await response.text();
            const nextDoc = new DOMParser().parseFromString(html, 'text/html');
            const nextMain = nextDoc.querySelector('#main-content');
            const currentMain = document.querySelector('#main-content');
            if (nextMain && currentMain) currentMain.innerHTML = nextMain.innerHTML;
            window.scrollTo({ top: scrollY, behavior: 'instant' in document.documentElement.style ? 'instant' : 'auto' });
            if (activeId) document.getElementById(activeId)?.focus({ preventScroll: true });
        } catch (error) {
            console.warn('Could not refresh list after modal action.', error);
        }
        showToast(message || 'Saved successfully.', 'success');
    }

    function showToast(message, type) {
        let stack = document.querySelector('.bb-toast-stack');
        if (!stack) {
            stack = document.createElement('div');
            stack.className = 'bb-toast-stack';
            document.body.appendChild(stack);
        }
        const toast = document.createElement('div');
        toast.className = `bb-toast bb-toast--${type || 'success'}`;
        toast.innerHTML = `<strong></strong><span></span>`;
        toast.querySelector('strong').textContent = type === 'error' ? 'Error' : 'Success';
        toast.querySelector('span').textContent = message;
        stack.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('is-visible'));
        window.setTimeout(() => {
            toast.classList.remove('is-visible');
            window.setTimeout(() => toast.remove(), 180);
        }, 3600);
    }

    document.addEventListener('click', (event) => {
        const anchor = event.target.closest('a[href]');
        if (!shouldOpenInModal(anchor)) return;
        event.preventDefault();
        const url = new URL(anchor.href, window.location.origin);
        const kind = classify(url, anchor);
        modals[kind].open(url.href, linkLabel(anchor, kind), anchor);
    });

document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.closest('#main-content')) return;
        const methodInput = form.querySelector('input[name="_method"]');
        const isDelete = methodInput && methodInput.value.toUpperCase() === 'DELETE';
        if (!isDelete && !form.getAttribute('data-confirm')) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        const action = (form.action || '').toLowerCase();
        const isPrimary = !isDelete && (/\/post($|\/)/.test(action) || (form.getAttribute('data-confirm') || '') === 'primary');
        const confirmText = extractConfirmMessage(form) || (isDelete ? 'Delete this record?' : 'Are you sure?');
        confirmDialog.open(form, {
            tone: isPrimary ? 'primary' : 'danger',
            title: isPrimary ? 'Post to General Ledger' : 'Delete Record',
            message: confirmText,
            submitText: isPrimary ? 'Post' : 'Delete',
            trigger: event.submitter
        });
    }, true);

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        document.querySelectorAll('.bb-crud-modal.is-open').forEach(() => {
            Object.values(modals).forEach((modal) => modal.close());
        });
if (confirmDialog.node?.classList.contains('is-open')) confirmDialog.close();
    });

    window.CreateModal = CreateModal;
    window.EditModal = EditModal;
    window.ViewModal = ViewModal;
})();
