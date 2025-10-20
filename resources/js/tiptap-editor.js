import { Editor } from '@tiptap/core'
import StarterKit from '@tiptap/starter-kit'
import Image from '@tiptap/extension-image'
import Link from '@tiptap/extension-link'

export function initTiptapEditor(element, contentField, initialContent = '') {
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
                class: 'prose prose-sm sm:prose lg:prose-lg xl:prose-2xl mx-auto focus:outline-none min-h-[300px] p-4',
            },
        },
        onUpdate: ({ editor }) => {
            const html = editor.getHTML()
            contentField.value = html
            contentField.dispatchEvent(new Event('input'))
        },
    })

    return editor
}

export function setupTiptapToolbar(editor, toolbarElement) {
    // Bold button
    const boldBtn = toolbarElement.querySelector('[data-action="bold"]')
    if (boldBtn) {
        boldBtn.addEventListener('click', (e) => {
            e.preventDefault()
            editor.chain().focus().toggleBold().run()
        })
    }

    // Italic button
    const italicBtn = toolbarElement.querySelector('[data-action="italic"]')
    if (italicBtn) {
        italicBtn.addEventListener('click', (e) => {
            e.preventDefault()
            editor.chain().focus().toggleItalic().run()
        })
    }

    // Heading 1 button
    const h1Btn = toolbarElement.querySelector('[data-action="heading1"]')
    if (h1Btn) {
        h1Btn.addEventListener('click', (e) => {
            e.preventDefault()
            editor.chain().focus().toggleHeading({ level: 1 }).run()
        })
    }

    // Heading 2 button
    const h2Btn = toolbarElement.querySelector('[data-action="heading2"]')
    if (h2Btn) {
        h2Btn.addEventListener('click', (e) => {
            e.preventDefault()
            editor.chain().focus().toggleHeading({ level: 2 }).run()
        })
    }

    // Bullet list button
    const bulletBtn = toolbarElement.querySelector('[data-action="bulletList"]')
    if (bulletBtn) {
        bulletBtn.addEventListener('click', (e) => {
            e.preventDefault()
            editor.chain().focus().toggleBulletList().run()
        })
    }

    // Ordered list button
    const orderedBtn = toolbarElement.querySelector('[data-action="orderedList"]')
    if (orderedBtn) {
        orderedBtn.addEventListener('click', (e) => {
            e.preventDefault()
            editor.chain().focus().toggleOrderedList().run()
        })
    }

    // Image button
    const imageBtn = toolbarElement.querySelector('[data-action="image"]')
    if (imageBtn) {
        imageBtn.addEventListener('click', (e) => {
            e.preventDefault()
            const url = prompt('Enter image URL:')
            if (url) {
                editor.chain().focus().setImage({ src: url }).run()
            }
        })
    }

    // Link button
    const linkBtn = toolbarElement.querySelector('[data-action="link"]')
    if (linkBtn) {
        linkBtn.addEventListener('click', (e) => {
            e.preventDefault()
            const url = prompt('Enter link URL:')
            if (url) {
                editor.chain().focus().setLink({ href: url }).run()
            } else {
                editor.chain().focus().unsetLink().run()
            }
        })
    }
}
