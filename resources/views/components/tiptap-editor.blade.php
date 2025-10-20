@props(['name' => 'content', 'value' => ''])

@php
    $editorId = 'tiptapEditor' . uniqid();
@endphp

<div x-data="{{ $editorId }}()" x-init="initEditor()" class="border border-gray-300 rounded-lg overflow-hidden">
    <!-- Toolbar -->
    <div class="bg-gray-100 border-b border-gray-300 p-2 flex flex-wrap gap-1" x-ref="toolbar">
        <button type="button" data-action="bold" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 font-bold">
            B
        </button>
        <button type="button" data-action="italic" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 italic">
            I
        </button>
        <button type="button" data-action="heading1" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50">
            H1
        </button>
        <button type="button" data-action="heading2" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50">
            H2
        </button>
        <button type="button" data-action="bulletList" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50">
            • List
        </button>
        <button type="button" data-action="orderedList" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50">
            1. List
        </button>
        <button type="button" data-action="image" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50">
            📷 Image
        </button>
        <button type="button" data-action="link" 
                class="px-3 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50">
            🔗 Link
        </button>
    </div>

    <!-- Editor -->
    <div x-ref="editor" class="bg-white min-h-[300px]"></div>
    
    <!-- Hidden input to store content -->
    <input type="hidden" wire:model="{{ $name }}" x-ref="contentField">
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('{{ $editorId }}', () => ({
            editor: null,
            
            initEditor() {
                if (typeof window.initTiptapEditor === 'undefined') {
                    console.error('Tiptap editor not loaded');
                    return;
                }
                
                const initialContent = {!! json_encode($value) !!};
                
                this.editor = window.initTiptapEditor(
                    this.$refs.editor, 
                    this.$refs.contentField,
                    initialContent || ''
                );
                
                window.setupTiptapToolbar(this.editor, this.$refs.toolbar);
            },
            
            destroy() {
                if (this.editor) {
                    this.editor.destroy();
                }
            }
        }));
    });
</script>
