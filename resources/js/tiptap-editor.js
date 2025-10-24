import { Editor } from "@tiptap/core";
import Placeholder from "@tiptap/extension-placeholder";
import StarterKit from "@tiptap/starter-kit";
import Underline from "@tiptap/extension-underline";
import Link from "@tiptap/extension-link";

window.setupEditor = (content, placeholder) => {
    let editor;
    const actions = [
        {
            id: "#hs-editor-tiptap [data-hs-editor-bold]",
            fn: () => editor.chain().focus().toggleBold().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-italic]",
            fn: () => editor.chain().focus().toggleItalic().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-underline]",
            fn: () => editor.chain().focus().toggleUnderline().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-strike]",
            fn: () => editor.chain().focus().toggleStrike().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-link]",
            fn: () => {
                const url = window.prompt("URL");
                editor
                    .chain()
                    .focus()
                    .extendMarkRange("link")
                    .setLink({ href: url })
                    .run();
            },
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-ol]",
            fn: () => editor.chain().focus().toggleOrderedList().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-ul]",
            fn: () => editor.chain().focus().toggleBulletList().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-blockquote]",
            fn: () => editor.chain().focus().toggleBlockquote().run(),
        },
        {
            id: "#hs-editor-tiptap [data-hs-editor-code]",
            fn: () => editor.chain().focus().toggleCode().run(),
        },
    ];
    actions.forEach(({ id, fn }) => {
        const action = document.querySelectorAll(id);
        action.forEach((item) => {
            if (item === null) return;

            item.addEventListener("click", fn);
        });
    });
    return {
        content: content,
        init(element) {
            editor = new Editor({
                element: element,
                extensions: [
                    StarterKit.configure({
                        history: false,
                        bold: {
                            HTMLAttributes: {
                                class: "font-bold",
                            },
                        },
                        bulletList: {
                            HTMLAttributes: {
                                class: "list-disc list-inside text-gray-800 dark:text-gray-200",
                            },
                        },
                        listItem: true,
                        blockquote: {
                            HTMLAttributes: {
                                class: "text-gray-800 sm:text-xl dark:text-gray-200",
                            },
                        },
                        orderedList: {
                            HTMLAttributes: {
                                class: "list-decimal list-inside text-gray-800 dark:text-gray-200",
                            },
                        },
                    }),
                    Placeholder.configure({
                        placeholder: placeholder,
                        emptyNodeClass:
                            "first:before:text-gray-400 first:before:float-left first:before:content-[attr(data-placeholder)] first:before:pointer-events-none text-sm",
                    }),
                    Underline,
                    Link.configure({
                        HTMLAttributes: {
                            class: "inline-flex items-center gap-x-1 text-primary-500 decoration-2 hover:underline font-medium",
                        },
                    }),
                ],
                content: this.content,
                onUpdate: ({ editor }) => {
                    this.content = editor.getHTML();
                },
            });
            this.$watch("content", (content) => {
                if (content === editor.getHTML()) return;
                editor.commands.setContent(content, false);
            });
        },
    };
};
