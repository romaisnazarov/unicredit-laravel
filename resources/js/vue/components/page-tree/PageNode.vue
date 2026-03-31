<template>
    <div
        class="node"
        :class="{
            'has-children': node.children?.length,
            'is-expanded': isExpanded && node.children?.length,
            'is-collapsed': !isExpanded && node.children?.length,
            'is-active': node.active
        }"
        :data-id="node.id"
        :data-parent-id="node.parent_id || ''"
    >
        <div class="node-content">
            <div class="drag-handle" title="Перетащить">
                <svg class="drag-icon" viewBox="0 0 24 24">
                    <path d="M4 8h16M4 16h16"/>
                </svg>
            </div>

            <div class="node-body">
                <div class="node-header">
                    <div class="node-info">
                        <div
                            class="node-title"
                            @click.stop="$emit('node-click', node.id)"
                        >
                            {{ node.tod?.admin_title || node.tod?.title || 'Без названия' }}
                        </div>
                        <div
                            v-if="node.active"
                            class="node-url"
                        >{{ node.url || '/' }}</div>
                    </div>

                    <a
                        v-if="node.edit_url"
                        :href="node.edit_url"
                        class="edit-btn"
                        title="Редактировать"
                    >
                        <svg class="edit-icon" viewBox="0 0 24 24">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span class="edit-text">Ред.</span>
                    </a>
                </div>
            </div>

            <div
                v-if="node.children?.length"
                class="expand-indicator"
                @click.stop="$emit('node-click', node.id)"
            >
                {{ isExpanded ? '-' : '+' }}
            </div>
        </div>

        <div
            class="node-children-wrapper"
            :class="{ 'has-items': node.children?.length }"
            @dragover="handleDragOver"
            @dragleave="handleDragLeave"
            @drop="handleDrop"
        >
            <draggable
                v-model="node.children"
                :group="{ name: 'pages', pull: true, put: true }"
                item-key="id"
                handle=".drag-handle"
                @end="$emit('drag-end', $event)"
            >
                <template #item="{ element }">
                    <PageNode
                        :node="element"
                        :expanded-nodes="expandedNodes"
                        @node-click="$emit('node-click', $event)"
                        @drag-end="$emit('drag-end', $event)"
                    />
                </template>

                <template #footer>
                    <div
                        v-if="!node.children?.length"
                        class="drop-zone"
                        @drag-end="$emit('drag-end', $event)"
                        :class="{ 'drag-over': isDragOver }"
                    ></div>
                </template>
            </draggable>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import draggable from 'vuedraggable'

const props = defineProps({
    node: Object,
    expandedNodes: {
        type: Set,
        required: true
    }
})

const emit = defineEmits(['node-click', 'drag-end', 'item-dropped'])

const isExpanded = computed(() => props.expandedNodes.has(props.node.id))
const isDragOver = ref(false)

const handleDragOver = (e) => {
    if (!props.node.children?.length) {
        e.preventDefault()
        isDragOver.value = true
    }
}

const handleDragLeave = () => {
    isDragOver.value = false
}

const handleDrop = (e) => {
    e.preventDefault()
    isDragOver.value = false
    if (!props.node.children?.length) {
        emit('item-dropped', props.node.id)
    }
}

</script>

<style scoped>

.empty-hover.drag-over .drop-zone {
    border-color: #3b82f6;
    background-color: #eff6ff;
    transform: scale(1.02);
}

.node {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
    margin-bottom: 0.5rem;
    transition: all 0.2s ease;
}

.node:hover {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
}

.node.is-expanded {
    border-color: #3b82f6;
    border-right-color: transparent;
    box-shadow: 0 1px 3px rgba(59, 130, 246, 0.2);
}

.node.is-collapsed {
    border-color: #e5e7eb;
}

.node:not(.is-active) {
    border-color: #ff1e1e;
    box-shadow: 0 0 0 1px #c4c4c4;
}

.node-children-wrapper {
    position: relative;
    min-height: 10px;
}

.drop-zone {
    height: 30px;
    margin: 5px 0;
    border: 2px dashed #e5e7eb;
    border-radius: 4px;
    background-color: #f9fafb;
    transition: all 0.2s ease;
}

.drop-zone.drag-over {
    border-color: #3b82f6;
    background-color: #eff6ff;
    transform: scaleY(1.05);
}
.node > .node-children-wrapper {
    display: none;
}

.node.is-expanded > .node-children-wrapper {
    display: block;
}

.node:not(.has-children) > .node-children-wrapper {
    display: block;
    border-left: none;
    padding-left: 0;
}

.node-content {
    display: flex;
    align-items: flex-start;
    padding: 0.75rem;
    position: relative;
}

.drag-handle {
    padding: 0.25rem;
    color: #686868;
    background: #686868;
    border-radius: 0.25rem;
    cursor: move;
    margin-right: 0.5rem;
    transition: all 0.2s ease;
}

.drag-handle:hover {
    color: #6b7280;
    background: #f3f4f6;
}

.drag-icon {
    height: 1rem;
    width: 1rem;
}

.node-body {
    flex-grow: 1;
    min-width: 0;
}

.node-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.5rem;
}

.node-info {
    flex-grow: 1;
    min-width: 0;
}

.node-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #1f2937;
    cursor: pointer;
    word-wrap: break-word;
    word-break: break-word;
    transition: color 0.2s ease;
}

.node-title:hover {
    color: #3b82f6;
}

.node-url {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.25rem;
    word-wrap: break-word;
    word-break: break-word;
}

.edit-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    color: #3b82f6;
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    background: #eff6ff;
    border-radius: 0.25rem;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.edit-btn:hover {
    color: #2563eb;
    background: #dbeafe;
    transform: translateY(-1px);
}

.edit-icon {
    height: 0.75rem;
    width: 0.75rem;
}

.edit-text {
    display: none;
}

.expand-indicator {
    top: 0.75rem;
    right: 0.75rem;
    color: #9ca3af;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.2s ease;
    padding: 0.25rem;
}

.expand-indicator:hover {
    color: #6b7280;
    transform: scale(1.2);
}

@media (min-width: 640px) {
    .edit-text {
        display: inline;
    }
}

@media (max-width: 640px) {
    .node-title,
    .node-url {
        /* Убрано ограничение max-width для полного отображения названий */
    }
}


.drop-zone {
    height: 20px;
    margin: 2px 0;
    border: 2px dashed #e5e7eb;
    border-radius: 4px;
    background-color: #f9fafb;
    transition: all 0.2s ease;
}

.node-children:not(.has-children) .drop-zone {
    margin-left: 1.5rem;
}

.sortable-ghost .drop-zone {
    border-color: #3b82f6;
    background-color: #eff6ff;
}

.node.is-expanded > .node-children-wrapper {
    padding-left: 15px;
    border-left: 2px solid #e5e7eb;
    margin-left: 10px;
}

.node.is-expanded.has-children > .node-children-wrapper {
    padding-top: 8px;
}
</style>
