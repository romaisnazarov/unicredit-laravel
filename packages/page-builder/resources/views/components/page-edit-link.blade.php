<style>
    .page_edit_link-wrapper {
        position: fixed;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        z-index: 9999;
    }

    .page_edit_link {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background-color: #2563eb;
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        transition: background-color 0.2s ease-in-out;
    }

    .page_edit_link:hover {
        background-color: #1e40af;
    }

</style>
<div class="page_edit_link-wrapper">
    <a href="{{ $page_edit_link }}" class="page_edit_link" title="Редактировать страницу в админке"
       target="_blank">✏️</a>
    <br>
    <a href="{{ $page_exit_link }}" class="page_edit_link" title="Закрыть режим редактирования">❌</a>
</div>
