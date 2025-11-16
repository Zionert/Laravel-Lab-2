@extends('layouts.app')

@section('title','Edytor')

@push('styles')
<link rel="stylesheet" href="/plugins/ckeditor/contents.css">
<style>
    .editor-container {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 20px;
    }
    .documents-list {
        background: #f7fafc;
        border: 1px solid #e2e8f0;
        padding: 15px;
        max-height: 600px;
        overflow-y: auto;
    }
    .documents-list h3 {
        margin-top: 0;
        margin-bottom: 15px;
        color: #2d3748;
        font-size: 1.1rem;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
    }
    .document-item {
        padding: 10px;
        margin-bottom: 8px;
        background: white;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .document-item:hover {
        background: #edf2f7;
        border-color: #cbd5e0;
    }
    .document-item.active {
        background: #2d3748;
        color: #e2e8f0;
        border-color: #4a5568;
    }
    .document-name {
        font-weight: 500;
        margin-bottom: 4px;
    }
    .document-meta {
        font-size: 0.85rem;
        color: #718096;
    }
    .document-item.active .document-meta {
        color: #a0aec0;
    }
    .editor-form {
        background: white;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #2d3748;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e0;
        border-radius: 0;
        font-size: 14px;
        font-family: inherit;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2d3748;
    }
    .btn-group {
        display: flex;
        gap: 10px;
        margin-top: 1rem;
    }
    .btn {
        background: #2d3748;
        color: #e2e8f0;
        padding: 10px 20px;
        border: 1px solid #4a5568;
        border-radius: 0;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s;
    }
    .btn:hover {
        background: #1a202c;
        color: #ffffff;
    }
    .btn-secondary {
        background: #e2e8f0;
        color: #2d3748;
        border-color: #cbd5e0;
    }
    .btn-secondary:hover {
        background: #cbd5e0;
    }

    .btn-delete {
        background: #fdf2f2;
        color: #c53030;
        border: 1px solid #fecaca;
        border-radius: 4px;
        width: 28px;
        height: 28px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.2s;
        line-height: 1;
        margin-left: 10px;
        flex-shrink: 0;
        padding: 0;
    }
    .btn-delete:hover {
        background: #c53030;
        color: white;
        border-color: #c53030;
    }

    @media (max-width: 968px) {
        .editor-container {
            grid-template-columns: 1fr;
        }
        .documents-list {
            max-height: 300px;
        }
    }
</style>
@endpush

@section('content')
<h1>Edytor dokumentów</h1>

<div class="editor-container">
    <div class="documents-list">
        <h3>Prześlij plik</h3>
        <form method="POST" action="{{ route('editor.upload') }}" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div class="form-group">
                <label for="file">Wybierz plik do przesłania:</label>
                <input type="file" id="file" name="file" accept=".html,.htm,.txt,.md" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e0; border-radius: 0;">
                <small style="color: #718096; font-size: 0.85rem; display: block; margin-top: 5px;">
                    Dozwolone formaty: HTML, TXT, MD (max 5MB)
                </small>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Prześlij plik</button>
        </form>

        @if(isset($documents) && count($documents) > 0)
            <h3 style="margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 20px;">Istniejące dokumenty</h3>
            @foreach($documents as $index => $doc)
                <div class="document-item" data-filename="{{ $doc['name'] }}" onclick="loadDocument('{{ $doc['name'] }}', '{{ route('editor.load', ['file' => $doc['name']]) }}', event)">
                    <div style="flex-grow: 1;">
                        <div class="document-name">{{ $doc['name'] }}</div>
                        <div class="document-meta">
                            {{ number_format($doc['size'] / 1024, 2) }} KB • {{ $doc['modified'] }}
                        </div>
                    </div>

                    <button
                        title="Usuń plik"
                        class="btn-delete"
                        onclick="deleteDocument(this, '{{ $doc['name'] }}', '{{ route('editor.delete') }}', event)"
                    >
    &times;
</button>


                </div>
            @endforeach
        @else
            <div style="margin-top: 20px; padding: 15px; background: #f7fafc; border: 1px solid #e2e8f0;">
                <p style="color: #718096; font-size: 0.9rem; margin: 0;">Brak przesłanych dokumentów. Prześlij plik powyżej.</p>
            </div>
        @endif
    </div>

    <div class="editor-form">
        <div id="uploadPrompt" style="text-align: center; padding: 60px 20px; color: #718096;">
            <p style="font-size: 1.1rem; margin-bottom: 10px;">Najpierw prześlij plik</p>
            <p style="font-size: 0.9rem;">Wybierz plik z listy po lewej stronie lub prześlij nowy plik, aby rozpocząć edycję.</p>
        </div>

        <form method="POST" action="{{ route('editor.save') }}" id="editorForm" style="display: none;">
            @csrf
            <input type="hidden" name="existing_file" id="existingFile" value="" required>

            <div class="form-group">
                <label for="filename">Nazwa pliku:</label>
                <input type="text" id="filename" readonly style="background: #f7fafc; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="editor">Zawartość:</label>
                <textarea id="editor" name="content" style="min-height: 400px;"></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn">Zapisz zmiany</button>
                <button type="button" class="btn btn-secondary" onclick="clearEditor()">Wyczyść</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>

<script>
    let editorInstance = null;
    let editorPromise = null;
    let isEditorShown = false;

    function initializeEditor() {
        if (editorInstance) {
            return Promise.resolve(editorInstance);
        }
        if (editorPromise) {
            return editorPromise;
        }

        const textarea = document.getElementById('editor');
        if (!textarea) {
            return Promise.reject(new Error('Textarea for editor not found'));
        }

        editorPromise = ClassicEditor
            .create(textarea, {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'strikethrough', 'link', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'insertTable', 'undo', 'redo'
                    ]
                },
                table: {
                    contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                },
            })
            .then(editor => {
                editorInstance = editor;
                editorPromise = null;
                return editorInstance;
            })
            .catch(err => {
                console.error('Błąd inicjalizacji CKEditor 5:', err);
                editorPromise = null;
                throw err;
            });

        return editorPromise;
    }

    function setActiveListItem(filename) {
        document.querySelectorAll('.document-item').forEach(item => {
            item.classList.remove('active');
        });
        const item = document.querySelector(`[data-filename="${CSS.escape(filename)}"]`);
        if (item) item.classList.add('active');
    }

    function showEditorForm(filename) {
        document.getElementById('uploadPrompt').style.display = 'none';
        document.getElementById('editorForm').style.display = 'block';
        isEditorShown = true;
        document.getElementById('existingFile').value = filename;
        document.getElementById('filename').value = filename;
    }

    function loadDocument(filename, url, clickEvent) {
        if (clickEvent && clickEvent.defaultPrevented) {
            return;
        }
        setActiveListItem(filename);
        showEditorForm(filename);

        initializeEditor()
            .then(editor => {
                return fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'text/plain, text/html, application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Błąd sieci przy pobieraniu dokumentu: ' + response.statusText);
                    }
                    return response.text();
                })
                .then(content => {
                    try {
                        editor.setData(content);
                    } catch (e) {
                        console.error('Błąd przy ustawianiu zawartości edytora:', e);
                        const ta = document.getElementById('editor');
                        if (ta) ta.value = content;
                    }
                });
            })
            .catch(error => {
                console.error('Błąd podczas ładowania dokumentu:', error);
                alert('Błąd podczas ładowania dokumentu: ' + (error.message || error));
            });
    }

    function clearEditor() {
        document.getElementById('editorForm').reset();
        document.getElementById('existingFile').value = '';
        document.getElementById('filename').value = '';

        if (editorInstance) {
            try {
                editorInstance.setData('');
            } catch (e) {
                const ta = document.getElementById('editor');
                if (ta) ta.value = '';
            }
        } else {
            const ta = document.getElementById('editor');
            if (ta) ta.value = '';
        }

        document.querySelectorAll('.document-item').forEach(item => item.classList.remove('active'));
        document.getElementById('uploadPrompt').style.display = 'block';
        document.getElementById('editorForm').style.display = 'none';
        isEditorShown = false;
    }

    function deleteDocument(buttonElement, filename, url, event) {
        event.stopPropagation();
        event.preventDefault();

        if (!confirm(`Czy na pewno chcesz usunąć plik "${filename}"? Tej operacji nie można cofnąć.`)) {
            return;
        }

        const csrfInput = document.querySelector('form#uploadForm input[name="_token"]');
        const csrfToken = csrfInput ? csrfInput.value : null;

        fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ file: filename })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw new Error(err.message || 'Błąd serwera'); });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const itemToRemove = buttonElement.closest('.document-item');
                if (itemToRemove) itemToRemove.remove();

                const currentFile = document.getElementById('existingFile').value;
                if (currentFile === filename) {
                    clearEditor();
                }

                console.log(data.message || 'Usunięto plik');
            } else {
                alert('Błąd: ' + (data.message || 'Nie można usunąć pliku'));
            }
        })
        .catch(err => {
            console.error('Błąd podczas usuwania dokumentu:', err);
            alert('Wystąpił błąd podczas usuwania: ' + (err.message || err));
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const editorForm = document.getElementById('editorForm');
        if (editorForm) {
            editorForm.addEventListener('submit', function(e) {
                if (editorInstance) {
                    try {
                        const content = editorInstance.getData();
                        const textarea = document.getElementById('editor');
                        if (textarea) textarea.value = content;
                    } catch (err) {
                        console.error('Błąd pobierania danych z edytora przed wysłaniem formularza:', err);
                    }
                }
            });
        }

        @if(session('uploaded_file'))
            (function() {
                const uploadedFile = {!! json_encode(session('uploaded_file')) !!};
                const url = {!! json_encode(route('editor.load', ['file' => session('uploaded_file')])) !!};
                setTimeout(function() {
                    const fileItem = document.querySelector(`[data-filename="${CSS.escape(uploadedFile)}"]`);
                    if (fileItem) {
                        loadDocument(uploadedFile, url, null);
                    } else {
                        showEditorForm(uploadedFile);
                    }
                }, 150);
            })();
        @endif
    });
</script>
@endpush
