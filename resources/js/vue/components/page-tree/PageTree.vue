<template>
    <div class="page-tree">
        <div v-if="loading" class="loading-indicator">
            <svg class="spinner" viewBox="0 0 24 24">
                <path
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Загрузка...
        </div>

        <div v-else class="tree-wrapper">
            <draggable
                v-model="tree"
                :group="{ name: 'pages', pull: true, put: true }"
                item-key="id"
                handle=".drag-handle"
                @end="onDragEnd"
            >
                <template #item="{ element }">
                    <PageNode
                        :node="element"
                        :expanded-nodes="expandedNodes"
                        @node-click="onNodeClick"
                        @drag-end="onDragEnd"
                    />
                </template>
            </draggable>
        </div>
    </div>
</template>

<script setup>
import {ref, onMounted, defineProps, watch} from 'vue'
import axios from 'axios'
import draggable from 'vuedraggable'
import PageNode from './PageNode.vue'

const STORAGE_KEY = 'pageTreeExpandedNodes'
const tree = ref([])
const loading = ref(false)
const expandedNodes = ref(new Set())

const props = defineProps({
    apiGetTree: {
        type: String,
        required: true
    },
    apiTreeMove: {
        type: String,
        required: true
    },
    apiSorting: {
        type: String,
        required: true
    },
    apiSortModel: {
        type: String,
        required: true
    },
     csrf: {
         type: String,
         required: true
     }
})

const loadTree = async (v) => {
    try {
        loading.value = true
        const {data} = await axios.get(props.apiGetTree)
        tree.value = data
    } catch (error) {

        console.error(error)
    } finally {
        loading.value = false
    }
}

const onSorting = async ({items}) => {
    try {
        await axios.post(props.apiSorting, {
            '_token': props.csrf,
            model: props.apiSortModel,
            items: items
        }, {
            headers: {
                'Content-Type': 'application/json'
            }
        })

    } catch (error) {

        console.error(error)
        await loadTree()
    }
}

const onMoved = async ({id, parentId}) => {
    try {
        await axios.post(props.apiTreeMove, {
            '_token': props.csrf,
            id: id,
            parent_id: parentId
        })

    } catch (error) {

        console.error(error)
        await loadTree()
    }
}

const onDragEnd = (event) => {
    if (!event.item) return

    const itemId = event.item.dataset.id
    const movedElement = document.querySelector(`.node[data-id="${itemId}"]`)

    if (!movedElement) return

    const newParentElement = movedElement.parentNode.closest('.node')
    const newParentId = newParentElement?.dataset?.id || null

    const prevParentId = event.item.dataset.parentId || null

    const siblings = Array.from(movedElement.parentNode.children)
        .filter(el => el.classList.contains('node') && el.dataset.id)

    const sortMap = siblings.reduce((acc, el, index) => {
        acc[index] = {
            id: el.dataset.id,
            sortOrder: (index + 1) * 10
        }
        return acc
    }, {})

    if (newParentId !== prevParentId) {
        movedElement.setAttribute('data-parent-id', newParentId)
        onMoved({ id: itemId, parentId: newParentId })
            .then(() => onSorting({ items: sortMap }))
            .catch(() => loadTree())
    } else {
        onSorting({ items: sortMap })
    }
}


const loadExpandedNodes = () => {
    const saved = localStorage.getItem(STORAGE_KEY)
    if (saved) {
        try {
            const ids = JSON.parse(saved)
            ids.forEach(id => expandedNodes.value.add(id))
        } catch (e) {
            console.error('Failed to parse expanded nodes', e)
        }
    }
}

const saveExpandedNodes = () => {
    const ids = Array.from(expandedNodes.value)
    localStorage.setItem(STORAGE_KEY, JSON.stringify(ids))
}

watch(expandedNodes, () => {
    saveExpandedNodes()
}, { deep: true })

const initExpandedNodes = () => {
    loadExpandedNodes()

    const expandLevels = (nodes, level = 0) => {
        if (level > 1) return
        nodes.forEach(node => {
            if (node.children) expandLevels(node.children, level + 1)
        })
    }
    expandLevels(tree.value)
}

const onNodeClick = (nodeId) => {
    if (expandedNodes.value.has(nodeId)) {
        expandedNodes.value.delete(nodeId)
    } else {
        expandedNodes.value.add(nodeId)
    }
}

onMounted(async () => {
    await loadTree()
    initExpandedNodes()
})
</script>

<style scoped>
.page-tree {
    width: 70%;
    padding: 1rem;
    background-color: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
}

.loading-indicator {
    padding: 1.5rem 0;
    text-align: center;
    color: #6b7280;
}

.loading-indicator .spinner {
    height: 1.5rem;
    width: 1.5rem;
    margin-right: 0.5rem;
    display: inline-block;
    vertical-align: middle;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.tree-wrapper {
    margin-top: 0.5rem;
}

.tree-wrapper >>> .sortable-chosen {
    opacity: 0.8;
    background: #f3f4f6;
}

.tree-wrapper >>> .sortable-ghost {
    opacity: 0.5;
    background: #e5e7eb;
}
</style>

