import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";
import Image from "@tiptap/extension-image";
import Link from "@tiptap/extension-link";

export function initTiptapEditor(element, contentField, initialContent = "") {
    const editor = new Editor({
        element: element,
        extensions: [
            StarterKit,
            Image.configure({
                inline: true,
                allowBase64: true,
            }),
            Link.configure({
                openOnClick: false,
            }),
        ],
        content: initialContent,
        editorProps: {
            attributes: {
                class: "prose prose-sm sm:prose lg:prose-lg xl:prose-2xl mx-auto focus:outline-none min-h-[300px] p-4",
            },
        },
        onUpdate: ({ editor }) => {
            const html = editor.getHTML();
            contentField.value = html;
            contentField.dispatchEvent(new Event("input"));
        },
    });

    return editor;
}

export function setupTiptapToolbar(editor, toolbarElement) {
    const actionHandlers = {
        bold: () => editor.chain().focus().toggleBold().run(),
        italic: () => editor.chain().focus().toggleItalic().run(),
        heading1: () =>
            editor.chain().focus().toggleHeading({ level: 1 }).run(),
        heading2: () =>
            editor.chain().focus().toggleHeading({ level: 2 }).run(),
        bulletList: () => editor.chain().focus().toggleBulletList().run(),
        orderedList: () => editor.chain().focus().toggleOrderedList().run(),
        image: () => {
            const url = prompt("Enter image URL:");
            if (url) {
                editor.chain().focus().setImage({ src: url }).run();
            }
        },
        link: () => {
            const existingHref = editor.getAttributes("link").href;
            const url = prompt("Enter link URL:", existingHref || "");
            if (url) {
                editor.chain().focus().setLink({ href: url }).run();
            } else if (existingHref) {
                editor.chain().focus().unsetLink().run();
            }
        },
    };

    toolbarElement.querySelectorAll("button[data-action]").forEach((button) => {
        const action = button.dataset.action;

        if (!action || !actionHandlers[action]) {
            return;
        }

        if (button._tiptapHandler) {
            button.removeEventListener("click", button._tiptapHandler);
        }

        const handler = (event) => {
            event.preventDefault();

            if (editor.isDestroyed) {
                return;
            }

            actionHandlers[action]();
        };

        button.addEventListener("click", handler);
        button._tiptapHandler = handler;
    });
}
