@props(['name' => 'content', 'value' => ''])

<div x-data="tiptapEditor"
     x-init="initEditor()"
     class="overflow-hidden rounded-lg border border-gray-300">
    <!-- Toolbar -->
    <div class="flex flex-wrap gap-1 border-b border-gray-300 bg-gray-100 p-2"
         x-ref="toolbar">
        <button type="button"
                data-action="bold"
                class="rounded border border-gray-300 bg-white px-3 py-1 font-bold hover:bg-gray-50">
            B
        </button>
        <button type="button"
                data-action="italic"
                class="rounded border border-gray-300 bg-white px-3 py-1 italic hover:bg-gray-50">
            I
        </button>
        <button type="button"
                data-action="heading1"
                class="rounded border border-gray-300 bg-white px-3 py-1 hover:bg-gray-50">
            H1
        </button>
        <button type="button"
                data-action="heading2"
                class="rounded border border-gray-300 bg-white px-3 py-1 hover:bg-gray-50">
            H2
        </button>
        <button type="button"
                data-action="bulletList"
                class="rounded border border-gray-300 bg-white px-3 py-1 hover:bg-gray-50">
            • List
        </button>
        <button type="button"
                data-action="orderedList"
                class="rounded border border-gray-300 bg-white px-3 py-1 hover:bg-gray-50">
            1. List
        </button>
        <button type="button"
                data-action="image"
                class="rounded border border-gray-300 bg-white px-3 py-1 hover:bg-gray-50">
            📷 Image
        </button>
        <button type="button"
                data-action="link"
                class="rounded border border-gray-300 bg-white px-3 py-1 hover:bg-gray-50">
            🔗 Link
        </button>
    </div>

    <!-- Editor -->
    <div x-ref="editor"
         class="min-h-[300px] bg-white"></div>

    <!-- Hidden input to store content -->
    <input type="hidden"
           wire:model="{{ $name }}"
           x-ref="contentField">
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('tiptapEditor', () => ({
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
