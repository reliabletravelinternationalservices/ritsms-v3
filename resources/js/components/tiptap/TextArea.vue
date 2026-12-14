<script setup lang="ts">
import { onBeforeUnmount, watch } from 'vue'
import { EditorContent, useEditor } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import Placeholder from '@tiptap/extension-placeholder'
import UniqueID from '@tiptap/extension-unique-id'
import type { JSONContent } from '@tiptap/core'

const props = withDefaults(
    defineProps<{
        id?: string
        modelValue?: string | JSONContent | null
        placeholder?: string
        disabled?: boolean
    }>(),
    {
        id: undefined,
        modelValue: '',
        placeholder: 'Write something...',
        disabled: false,
    }
)

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void
}>()

/**
 * Remove trailing empty paragraphs from the HTML output.
 * Preserve intentional line breaks and paragraphs in the middle.
 */
const normalizeHtml = (html: string): string => {
    return html
        .replace(/(?:<p>(?:\s|<br\s*\/?>|&nbsp;)*<\/p>)+$/gi, '')
        .trim()
}

const editor = useEditor({
    content: props.modelValue ?? '',
    editable: !props.disabled,
    extensions: [
        StarterKit.configure({
            heading: {
                levels: [1, 2, 3],
            },
        }),
        UniqueID.configure({
            types: ['all'],
        }),
        Placeholder.configure({
            placeholder: props.placeholder,
        }),
    ],
    editorProps: {
        attributes: {
            id: props.id || '',
            class: 'min-h-[100px] w-full outline-none prose prose-sm max-w-none focus:outline-none',
        },
    },
    onUpdate: ({ editor }) => {
        const html = normalizeHtml(editor.getHTML())
        emit('update:modelValue', html)
    },
})

watch(
    () => props.modelValue,
    (value) => {
        const instance = editor.value

        if (!instance) return

        const content = value ?? ''

        if (
            typeof content === 'string' &&
            instance.getHTML() === content
        ) {
            return
        }

        instance.commands.setContent(content, {
            emitUpdate: false,
        })
    }
)

watch(
    () => props.disabled,
    (disabled) => {
        editor.value?.setEditable(!disabled)
    }
)

onBeforeUnmount(() => {
    editor.value?.destroy()
})
</script>

<template>
    <div class="w-full rounded-md border bg-background transition-colors focus-within:ring-2 focus-within:ring-ring focus-within:ring-offset-2"
        :class="{ 'cursor-not-allowed opacity-50': disabled }">
        <EditorContent :editor="editor" class="tiptap-textarea p-3" />
    </div>
</template>

<style>
.tiptap-textarea .ProseMirror {
    min-height: 100px;
    max-height: 250px;
    overflow-y: auto;
    outline: none;
}

.tiptap-textarea .ProseMirror p.is-editor-empty:first-child::before {
    content: attr(data-placeholder);
    float: left;
    height: 0;
    color: hsl(var(--muted-foreground));
    pointer-events: none;
}
</style>
