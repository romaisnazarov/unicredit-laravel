// Импортируем ApplicationController из Orchid
import ApplicationController from "../../../vendor/orchid/platform/resources/js/controllers/application_controller"
import Sortable from 'sortablejs';

// Dropzone и Bootstrap доступны глобально в админке Orchid через vendor файлы
// В оригинальном контроллере они импортируются через ES6 imports, но в нашем случае
// они должны быть доступны через window после загрузки vendor файлов Orchid
// Используем функции для динамического доступа, так как библиотеки могут загружаться асинхронно
const getDropzone = () => {
    // Проверяем разные возможные пути доступа к Dropzone
    return window.Dropzone || (typeof Dropzone !== 'undefined' ? Dropzone : null);
};

// В оригинальном контроллере используется import {Modal} from "bootstrap"
// В нашем случае библиотеки загружаются через vendor файлы Orchid и доступны глобально
// Используем прямой доступ, предполагая что библиотеки уже загружены
const getModal = () => window.bootstrap?.Modal;

/**
 * Кастомный контроллер для Upload поля документов
 * Полностью копирует функционал upload_controller из Orchid,
 * но переопределяет метод openLink() для использования original_name в URL
 */
export default class extends ApplicationController {

    /**
     *
     * @type {string[]}
     */
    static targets = [
        'search',
        'name',
        'original',
        'alt',
        'description',
        'url',
        'loadmore',
    ];

    /**
     *
     * @param props
     */
    constructor(props) {
        super(props);
        this.attachments = {};
        this.mediaList = [];
        this.allMediaList = {};
        // Текущее логическое имя документа (то, что в "Отображаемое имя")
        this.currentDisplayName = '';
    }

    initialize() {
        this.page = 1
    }

    /**
     *
     * @returns {string}
     */
    get dropname() {
        return this.element.querySelector('#' + this.data.get('id'));
    }

    /**
     *
     * @returns {string|{id: *}}
     */
    get activeAttachment() {
        return {
            id: this.activeAchivmentId,
            name: this[this.getAttachmentTargetKey('name')].value || '',
            alt: this[this.getAttachmentTargetKey('alt')].value || '',
            description: this[this.getAttachmentTargetKey('description')].value || '',
            original_name: this[this.getAttachmentTargetKey('original')].value || '',
        };
    }

    /**
     *
     * @param data
     */
    set activeAttachment(data) {
        this.activeAchivmentId = data.id;

        this[this.getAttachmentTargetKey('name')].value = data.name || '';
        this[this.getAttachmentTargetKey('original')].value = data.original_name || '';
        this[this.getAttachmentTargetKey('alt')].value = data.alt || '';
        this[this.getAttachmentTargetKey('description')].value = data.description || '';

        this.data.set('url', data.url);
    }

    /**
     * Закрытие модального окна
     */
    closeModal(event) {
        event.preventDefault();
        const dropname = this.dropname;
        const modalElement = dropname.querySelector(`.attachment.modal`);
        
        if (modalElement) {
            // Пробуем использовать jQuery, если доступен
            if (typeof jQuery !== 'undefined' && jQuery(modalElement).modal) {
                jQuery(modalElement).modal('hide');
            } 
            // Пробуем использовать Bootstrap Modal через window.bootstrap
            else {
                let Modal = window.bootstrap?.Modal;
                if (!Modal && window.bootstrap) {
                    Modal = window.bootstrap.Modal;
                }
                if (Modal) {
                    const modalInstance = Modal.getInstance(modalElement);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                }
            }
            
            // Fallback: используем нативный способ через классы Bootstrap
            if (modalElement.classList.contains('show')) {
                modalElement.classList.remove('show');
                modalElement.style.display = 'none';
                modalElement.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('modal-open');
                const backdrop = document.body.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();
            }
        }
    }

    /**
     * Переопределяем метод openLink для формирования URL на основе original_name
     * и открытия ссылки на публичном домене (APP_URL), а не на домене админки.
     */
    openLink(event) {
        event.preventDefault();

        // Получаем текущее значение original_name из поля ввода
        const originalNameInput = this[this.getAttachmentTargetKey('original')];
        const originalName = originalNameInput?.value || '';

        // Базовый публичный URL (APP_URL), прокинутый из Blade:
        // data-document-upload-public-url="{{ rtrim(config('app.url'), '/') }}"
        const publicBaseUrl = this.data.get('public-url') || '';

        // Если original_name заполнен, формируем URL /documents/{original_name}
        if (originalName) {
            if (publicBaseUrl) {
                const base = publicBaseUrl.replace(/\/+$/, '');
                const url = `${base}/documents/${encodeURIComponent(originalName)}`;
                window.open(url);
            } else {
                // Fallback: относительный URL (как раньше), если по какой-то причине base не задан
                const url = `/documents/${encodeURIComponent(originalName)}`;
                window.open(url);
            }
        } else {
            // Fallback на стандартный URL, если original_name не заполнен
            const defaultUrl = this.data.get('url');
            if (defaultUrl) {
                window.open(defaultUrl);
            }
        }
    }

    /**
     *
     */
    connect() {
        this.initDropZone();
        this.initSortable();
    }

    /**
     *
     */
    save() {
        const attach = this.activeAttachment;
        const dropname = this.dropname;

        // Обновляем логическое имя документа из поля "Отображаемое имя"
        this.currentDisplayName = attach.original_name || this.currentDisplayName;

        // Пробуем разные способы доступа к Bootstrap Modal
        let Modal = window.bootstrap?.Modal;
        if (!Modal && window.bootstrap) {
            Modal = window.bootstrap.Modal;
        }
        if (!Modal && typeof bootstrap !== 'undefined') {
            Modal = bootstrap.Modal;
        }
        
        const modalElement = dropname.querySelector(`.attachment.modal`);
        if (modalElement) {
            // Пробуем использовать jQuery, если доступен
            if (typeof jQuery !== 'undefined' && jQuery(modalElement).modal) {
                jQuery(modalElement).modal('toggle');
            } 
            // Пробуем использовать Bootstrap Modal через window.bootstrap
            else if (Modal) {
                let loadMediaModal = Modal.getOrCreateInstance(modalElement);
                loadMediaModal.toggle();
            }
            // Fallback: используем нативный способ через классы Bootstrap
            else {
                const isShown = modalElement.classList.contains('show');
                if (isShown) {
                    modalElement.classList.remove('show');
                    modalElement.style.display = 'none';
                    modalElement.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('modal-open');
                    const backdrop = document.body.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                } else {
                    modalElement.classList.add('show');
                    modalElement.style.display = 'block';
                    modalElement.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('modal-open');
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.setAttribute('data-bs-backdrop', 'static');
                    document.body.appendChild(backdrop);
                }
            }
        }

        const name = attach.name + attach.id;

        if (this.attachments.hasOwnProperty(name)) {
            this.attachments[name].name = attach.name;
            this.attachments[name].alt = attach.alt;
            this.attachments[name].description = attach.description;
            this.attachments[name].original_name = attach.original_name;
        }

        // Отправляем только разрешенные поля из fillable
        const dataToSend = {
            name: attach.name,
            original_name: this.currentDisplayName || attach.original_name,
            alt: attach.alt,
            description: attach.description
        };

        axios
            .put(this.prefix(`/systems/files/post/${attach.id}`), dataToSend)
            .then(() => {
                // Обновляем данные в локальном кэше
                if (this.attachments.hasOwnProperty(name)) {
                    Object.assign(this.attachments[name], dataToSend);
                }
            })
            .catch((error) => {
                console.error('Error saving attachment:', error);
                this.alert('Ошибка', 'Не удалось сохранить изменения файла');
            });
    }

    /**
     *
     * @param dataKey
     * @returns {string}
     */
    getAttachmentTargetKey(dataKey) {
        return `${dataKey}Target`;
    }

    /**
     *
     * @param data
     */
    loadInfo(data) {
        const name = data.name + data.id;

        if (!this.attachments.hasOwnProperty(name)) {
            this.attachments[name] = data;
        }

        // Обновляем текущее логическое имя документа из базы,
        // но только если ранее оно не было явно задано
        if (!this.currentDisplayName && data.original_name) {
            this.currentDisplayName = data.original_name;
        }

        const prepared = {
            ...data,
            original_name: this.currentDisplayName || data.original_name || '',
        };

        this.activeAttachment = prepared;
    }

    /**
     *
     */
    resortElement() {
        const items = {};
        const self = this;
        const dropname = this.dropname;
        const CancelToken = axios.CancelToken;

        if (typeof this.cancelRequest === 'function') {
            this.cancelRequest();
        }

        let elements = dropname.querySelectorAll(`:scope .file-sort`);
        elements.forEach((value, index) => {
           const id = value.getAttribute('data-file-id');
           items[id] = index;
        });

        axios
            .post(this.prefix('/systems/files/sort'), {
                files: items,
            }, {
                cancelToken: new CancelToken(function executor(c) {
                    self.cancelRequest = c;
                }),
            })
            .then();
    }

    /**
     *
     */
    initSortable() {
        new Sortable(this.element.querySelector('.sortable-dropzone'), {
            animation: 150,
            onEnd: () => {
                this.resortElement();
            },
        });
    }

    /**
     *
     * @param dropname
     * @param name
     * @param file
     */
    addSortDataAtributes(dropname, name, file) {

        const items = dropname.querySelectorAll(' .dz-complete');

        if(items !== null && items.item(items.length -1)!==null){
            items.item(items.length -1).setAttribute('data-file-id',file.id);
            items.item(items.length -1).classList.add('file-sort');
        }

       const node = document.createElement('input');
        node.setAttribute('type','hidden');
        node.setAttribute('name', name+ '[]');
        node.setAttribute('value',file.id);
        node.classList.add('files-'+file.id);
        dropname.appendChild(node);

    }

    /**
     *
     */
    initDropZone() {
        const self = this;
        const data = this.data.get('data') && JSON.parse(this.data.get('data'));
        const storage = this.data.get('storage');
        const name = this.data.get('name');
        const loadInfo = this.loadInfo.bind(this);
        const dropname = this.dropname;
        const groups = this.data.get('groups');
        const uploadPath = this.data.get('path');
        const multiple = !!this.data.get('multiple');
        const isMediaLibrary = this.data.get('is-media-library');

        const removeButtonTemplate = this.element.querySelector('#' + this.data.get('id') + '-remove-button').innerHTML.trim();
        const editButtonTemplate = this.element.querySelector('#' + this.data.get('id') + '-edit-button').innerHTML.trim();

        const controller = this;

        const urlDelete = this.prefix(`/systems/files/`);

        const Dropzone = getDropzone();
        if (!Dropzone) {
            console.error('Dropzone is not available');
            return;
        }
        this.dropZone = new Dropzone(this.element.querySelector('#' + this.data.get('id')), {
            url: this.prefix('/systems/files'),
            method: 'post',
            uploadMultiple: true,
            maxFilesize: this.data.get('max-file-size'),
            maxFiles: multiple ? this.data.get('max-files') : 1,
            timeout: this.data.get('timeout'),
            acceptedFiles: this.data.get('accepted-files'),
            resizeQuality: this.data.get('resize-quality'),
            resizeWidth: this.data.get('resize-width'),
            resizeHeight: this.data.get('resize-height'),
            paramName: 'files',

            previewsContainer: dropname.querySelector('.visual-dropzone'),
            addRemoveLinks: false,
            dictFileTooBig: 'File is big',
            autoDiscover: false,

            init: function () {

                this.on('addedfile', (e) => {
                    console.log('dropzone.addedfile');

                    if (this.files.length > this.options.maxFiles) {
                        controller.alert('Validation error', 'Max files');
                        this.removeFile(e);
                    }

                    const Dropzone = getDropzone();
                    if (!Dropzone) {
                        console.error('Dropzone is not available');
                        return;
                    }
                    const editButton = Dropzone.createElement(editButtonTemplate);
                    const removeButton = Dropzone.createElement(removeButtonTemplate);

                    removeButton.addEventListener('click', (event) => {
                        event.preventDefault();
                        event.stopPropagation();
                        this.removeFile(e);
                    });

                    editButton.addEventListener('click', () => {
                        loadInfo(e.data);

                        // Пробуем разные способы доступа к Bootstrap Modal
                        let Modal = window.bootstrap?.Modal;
                        if (!Modal && window.bootstrap) {
                            Modal = window.bootstrap.Modal;
                        }
                        if (!Modal && typeof bootstrap !== 'undefined') {
                            Modal = bootstrap.Modal;
                        }
                        
                        const modalElement = dropname.querySelector(`.attachment.modal`);
                        if (modalElement) {
                            // Пробуем использовать jQuery, если доступен
                            if (typeof jQuery !== 'undefined' && jQuery(modalElement).modal) {
                                jQuery(modalElement).modal('show');
                            } 
                            // Пробуем использовать Bootstrap Modal через window.bootstrap
                            else if (Modal) {
                                const attachmentModal = Modal.getOrCreateInstance(modalElement);
                                attachmentModal.show();
                            }
                            // Fallback: используем нативный способ через классы Bootstrap
                            else {
                                modalElement.classList.add('show');
                                modalElement.style.display = 'block';
                                modalElement.setAttribute('aria-hidden', 'false');
                                document.body.classList.add('modal-open');
                                const backdrop = document.createElement('div');
                                backdrop.className = 'modal-backdrop fade show';
                                backdrop.setAttribute('data-bs-backdrop', 'static');
                                document.body.appendChild(backdrop);
                            }
                        }
                    });

                    e.previewElement.appendChild(removeButton);
                    e.previewElement.appendChild(editButton);
                });

                this.on("maxfilesexceeded", (file) => {
                    controller.alert('Validation error', 'Max files exceeded');
                    this.removeFile(file);
                });

                this.on('sending', (file, xhr, formData) => {
                    let token = document.querySelector('meta[name=\'csrf_token\']').getAttribute('content')
                    formData.append('_token',token);
                    formData.append('storage', storage);
                    formData.append('group', groups);
                    formData.append('path', uploadPath);
                });

                this.on('removedfile', file => {
                    if (file.hasOwnProperty('data') && file.data.hasOwnProperty('id')) {
                        let removeItem = dropname.querySelector(`.files-${file.data.id}`);
                        if(removeItem!==null && removeItem.parentNode!==null){
                            removeItem.parentNode.removeChild(removeItem);
                        }
                        !isMediaLibrary && axios
                            .delete(urlDelete + file.data.id, {
                                storage: storage,
                            })
                            .then();
                    }
                });

                if (!multiple) {
                    this.hiddenFileInput.removeAttribute('multiple');
                }

                const images = data;

                if (images) {
                    Object.values(images).forEach((item) => {
                        const file = {
                            id: item.id,
                            name: item.original_name,
                            size: item.size,
                            type: item.mime,
                            status: (getDropzone()?.ADDED) || 'added',
                            url: `${item.url}`,
                            data: item,
                        };

                        this.emit('addedfile', file);
                        this.emit('thumbnail', file, file.url);
                        this.emit('complete', file);
                        this.files.push(file);
                        self.addSortDataAtributes(dropname, name, item);
                    });
                }

                let removeItem = dropname.querySelector(`.dz-progress`);
                if(removeItem!==null && removeItem.parentNode!==null){
                    removeItem.parentNode.removeChild(removeItem);
                }
            },
            error(file, response) {
                controller.alert('Validation error', 'File upload error');

                this.removeFile(file);

                if (Object.prototype.toString.call(response).replace(/^\[object (.+)\]$/, '$1').toLowerCase() === 'string') {
                    return response;
                }
                return response.message;
            },
            success(file, response) {

                if (!Array.isArray(response)) {
                    response = [response];
                }

                let saved = null;
                response.forEach((item) => {
                    if (file.name === item.original_name) {
                        saved = item;
                        return false;
                    }
                });

                if (!saved && response[0]) {
                    saved = response[0];
                }

                if (saved) {
                    // Если уже есть логическое имя документа — переносим его на новый Attachment
                    if (controller.currentDisplayName) {
                        saved.original_name = controller.currentDisplayName;

                        axios
                            .put(controller.prefix(`/systems/files/post/${saved.id}`), {
                                original_name: controller.currentDisplayName,
                            })
                            .catch((error) => {
                                console.error('Error updating attachment original_name after upload:', error);
                            });
                    } else if (saved.original_name) {
                        controller.currentDisplayName = saved.original_name;
                    }

                    file.data = saved;

                    self.addSortDataAtributes(dropname, name, file.data);
                    self.resortElement();
                }
            },
        });
    }

    /**
     *
     */
    openMedia() {
        const dropname = this.dropname;
        dropname.querySelector('.media-loader').style.display = "";
        dropname.querySelector('.media-results').style.display = "none";

        this.resetPage();
        this.loadMedia();
    }

    /**
     *
     */
    loadMore(event) {
        event.preventDefault();
        this.page++;
        this.loadMedia();
    }

    /**
     *
     */
    resetPage() {
        this.allMediaList = {}; // Reset all media list
        this.page = 1; // Reset page

        this.dropname.querySelector(`.media-results`).innerHTML = "";
    }

    /**
     *
     */
    loadMedia() {
        const self = this;
        const CancelToken = axios.CancelToken;
        const dropname = this.dropname;

        if (typeof this.cancelRequest === 'function') {
            this.cancelRequest();
        }

        // Пробуем разные способы доступа к Bootstrap Modal
        let Modal = window.bootstrap?.Modal;
        if (!Modal && window.bootstrap) {
            Modal = window.bootstrap.Modal;
        }
        if (!Modal && typeof bootstrap !== 'undefined') {
            Modal = bootstrap.Modal;
        }
        
        const modalElement = dropname.querySelector(`.media.modal`);
        if (modalElement) {
            // Пробуем использовать jQuery, если доступен
            if (typeof jQuery !== 'undefined' && jQuery(modalElement).modal) {
                jQuery(modalElement).modal('show');
            } 
            // Пробуем использовать Bootstrap Modal через window.bootstrap
            else if (Modal) {
                let loadMediaModal = Modal.getOrCreateInstance(modalElement);
                loadMediaModal.show();
            }
            // Fallback: используем нативный способ через классы Bootstrap
            else {
                modalElement.classList.add('show');
                modalElement.style.display = 'block';
                modalElement.setAttribute('aria-hidden', 'false');
                document.body.classList.add('modal-open');
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.setAttribute('data-bs-backdrop', 'static');
                document.body.appendChild(backdrop);
            }
        }


        let filter = {
            disk: this.data.get('storage'),
            original_name: this.searchTarget.value,
            group: this.data.get('groups') || null,
        };

        Object.keys(filter).forEach((key) => (filter[key] === null) && delete filter[key]);

        axios
            .post(this.prefix(`/systems/media?page=${this.page}`), {
                filter
            }, {
                cancelToken: new CancelToken(function executor(c) {
                    self.cancelRequest = c;
                }),
            })
            .then((response) => {
                this.mediaList = response.data.data;
                // show/hide load more
                this.loadmoreTarget.classList.toggle('d-none', response.data.last_page === this.page);
                this.renderMedia();
            });
    }

    /**
     *
     */
    renderMedia() {
        this.mediaList.forEach((element, key) => {
            const index = this.page + '-' + key;

            const template = this.element
                .querySelector('#' + this.data.get('id') + '-media')
                .content
                .querySelector('.media-item')
                .cloneNode(true);

            template.innerHTML = template.innerHTML
                .replace(/{index}/, index)
                .replace(/{element.url}/, element.url)
                .replace(/{element.original_name}/, element.original_name)
                .replace(/{element.original_name}/, element.original_name);

            this.dropname.querySelector(`.media-results`).appendChild(template);
            this.allMediaList[index] = element;
        });

        this.dropname.querySelector('.media-loader').style.display = "none";
        this.dropname.querySelector('.media-results').style.display = "";
    }

    /**
     *
     */
    addFile(event) {
        const key = event.currentTarget.dataset.key;
        const file = this.allMediaList[key]

        this.addedExistFile(file);

        if (this.data.get('close-on-add')) {
            // Пробуем разные способы доступа к Bootstrap Modal
            let Modal = window.bootstrap?.Modal;
            if (!Modal && window.bootstrap) {
                Modal = window.bootstrap.Modal;
            }
            if (!Modal && typeof bootstrap !== 'undefined') {
                Modal = bootstrap.Modal;
            }
            
            const modalElement = this.dropname.querySelector(`.media.modal`);
            if (modalElement) {
                // Пробуем использовать jQuery, если доступен
                if (typeof jQuery !== 'undefined' && jQuery(modalElement).modal) {
                    jQuery(modalElement).modal('hide');
                } 
                // Пробуем использовать Bootstrap Modal через window.bootstrap
                else if (Modal) {
                    let loadMediaModal = Modal.getOrCreateInstance(modalElement);
                    loadMediaModal.hide();
                }
                // Fallback: используем нативный способ через классы Bootstrap
                else {
                    modalElement.classList.remove('show');
                    modalElement.style.display = 'none';
                    modalElement.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('modal-open');
                    const backdrop = document.body.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
            }
        }
    }

    /**
     *
     * @param attachment
     */
    addedExistFile(attachment) {
        const multiple = !!this.data.get('multiple');
        const maxFiles = multiple ? this.data.get('max-files') : 1;

        if (this.dropZone.files.length >= maxFiles) {
            this.alert('Max files exceeded');
            return;
        }

        /** todo: Дублируется дважды */
        const file = {
            id: attachment.id,
            name: attachment.original_name,
            size: attachment.size,
            type: attachment.mime,
            status: Dropzone.ADDED,
            url: `${attachment.url}`,
            data: attachment,
        };

        this.dropZone.emit('addedfile', file);
        this.dropZone.emit('thumbnail', file, file.url);
        this.dropZone.emit('complete', file);
        this.dropZone.files.push(file);
        this.addSortDataAtributes(this.dropname, this.data.get('name'), file);
        this.resortElement();
    }
}
