import Quill from 'quill';
import 'quill/dist/quill.snow.css';

export function initBodyEditor() {
    const editorEl = document.getElementById('quillEditor');
    const hiddenInput = document.getElementById('bodyInput');
    if (!editorEl || !hiddenInput) return;

    const quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Write your blog post...',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'clean'],
            ],
        },
    });

    // Load initial or old('Body') content if present
    if (hiddenInput.value) {
        quill.clipboard.dangerouslyPasteHTML(hiddenInput.value);
    }

    const form = editorEl.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            const html = quill.root.innerHTML;
            // Treat an empty Quill paragraph as blank so required validation catches it
            hiddenInput.value = html === '<p><br></p>' ? '' : html;
        });
    }
}