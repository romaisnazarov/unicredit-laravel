import EditorJS from '@editorjs/editorjs';
import Header from '@editorjs/header';
import CodeTool from '@editorjs/code'
import Delimiter from '@editorjs/delimiter'
import Embed from '@editorjs/embed'
import ImageTool from '@editorjs/image';
import InlineCode from '@editorjs/inline-code';
import List from '@editorjs/list';
import Marker from '@editorjs/marker';
import Quote from '@editorjs/quote';
import Warning from '@editorjs/warning';
import ResponsiveImageTool from "../editor_plugins/responsive_image_tool";
import ResponsiveGalleryTool from "../editor_plugins/responsive_gallery_tool";
import VideoPosterTool from "../editor_plugins/video_poster_tool";
import ParagraphTypeTune from "../editor_plugins/tunes/paragraph_type_tune";
import OpacityTune from "../editor_plugins/tunes/opacity_tune";
import InlineDocumentTool from "../editor_plugins/inline_document_tool";
import CustomTableTool from "../editor_plugins/custom_table/custom_table_tool";
import Subscript from "../editor_plugins/subscript";
import Strikethrough from "../editor_plugins/strikethrough";
import Underline from '@editorjs/underline';
import Superscript from "../editor_plugins/superscript";
import Tooltip from "../editor_plugins/tooltip";
import NumberedListTool from "../editor_plugins/numbered_list_tool";
import UnorderedListTool from "../editor_plugins/unordered_list_tool";
import AnchorTune from "../editor_plugins/tunes/anchor_tune";
import EmbedVkTool from "../editor_plugins/embed_vk_tool";
import EmbedRutubeTool from "../editor_plugins/embed_rutube_tool";
import TableTypeTune from "../editor_plugins/tunes/table_type_tune";
import Hyperlink from 'editorjs-hyperlink';
import MarginTune from "../editor_plugins/tunes/margin_tune";

require('../../css/editorjs.css');

export default class extends window.Controller {
    static values = {
        content: String,
        tools: Object,
        field: String,
        input: String
    };

    connect()
    {
        const backendTools = this._getTools();

        const allTools = {
            ...backendTools,
            paragraphType: ParagraphTypeTune,
            opacityTune: OpacityTune,
            anchorTune: AnchorTune,
            tableTypeTune: TableTypeTune,
            marginTune: MarginTune,
            inline_code: {
                class: InlineCode
            },
            marker: {
                class: Marker
            },
            underline: {
                class: Underline
            },
            strikethrough: {
                class: Strikethrough
            },
            subscript: {
                class: Subscript
            },
            superscript: {
                class: Superscript
            },
            tooltip: {
                class: Tooltip
            },
            inline_document: {
                class: InlineDocumentTool
            },
            hyperlink: {
                class: Hyperlink,
                config: {
                    shortcut: 'CMD+L',
                    target: '_blank',
                    rel: 'nofollow',
                    availableTargets: ['_blank', '_self'],
                    availableRels: ['author', 'noreferrer'],
                    validate: false,
                },
            },
            paragraph: {
                tunes: ['paragraphType', 'opacityTune', 'anchorTune', 'marginTune'],
                inlineToolbar: [
                    'bold',
                    'italic',
                    'marker',
                    'inline_code',
                    'underline',
                    'strikethrough',
                    'subscript',
                    'superscript',
                    'inline_document',
                    'tooltip',
                    'hyperlink',
                ]
            },
            list: {
                class: List,
                inlineToolbar: true,
            },
            custom_table: {
                class: CustomTableTool,
                inlineToolbar: true,
                tunes: ['tableTypeTune', 'anchorTune', 'marginTune']
            },
        };

        // Добавляем marginTune к инструментам из backend, если они существуют
        const toolsToAddMarginTune = ['warning', 'quote', 'responsive_image', 'video_poster', 'embed_vk', 'embed_rutube', 'embed', 'paragraph'];
        toolsToAddMarginTune.forEach(toolKey => {
            if (allTools[toolKey]) {
                // Если инструмент уже есть в allTools (из backendTools), создаем новый объект с tunes
                const existingTunes = allTools[toolKey].tunes || [];
                if (!existingTunes.includes('marginTune')) {
                    allTools[toolKey] = {
                        ...allTools[toolKey],
                        tunes: [...existingTunes, 'marginTune']
                    };
                }
            } else {
                // Если инструмента нет в backendTools, создаем его с tunes
                const toolClassMap = {
                    'warning': Warning,
                    'quote': Quote,
                    'responsive_image': ResponsiveImageTool,
                    'video_poster': VideoPosterTool,
                    'embed_vk': EmbedVkTool,
                    'embed_rutube': EmbedRutubeTool,
                    'embed': Embed
                };
                if (toolClassMap[toolKey]) {
                    allTools[toolKey] = {
                        class: toolClassMap[toolKey],
                        tunes: ['marginTune']
                    };
                }
            }
        });

        this.editor = new EditorJS({
            holder: this.fieldValue,
            i18n: {
                messages: {
                    ui: {
                        "toolbar": {
                            "toolbox": {
                                "Add": "Добавить"
                            }
                        },
                        "blockTunes": {
                            "toggler": {
                                "Click to tune": "Нажмите для настройки",
                                "or drag to move": "или перетащите для перемещения"
                            },
                            "dragger": {
                                "Click to tune": "Нажмите для настройки",
                                "or drag to move": "или перетащите для перемещения"
                            },
                            "deleter": {
                                "Click to delete": "Нажмите для удаления",
                                "or drag to move": "или перетащите для перемещения"
                            },
                            "converter": {
                                "Convert to": "Преобразовать в"
                            }
                        },
                        "inlineToolbar": {
                            "converter": {
                                "Convert to": "Преобразовать в"
                            }
                        },
                        "converter": {
                            "Convert to": "Преобразовать в"
                        },
                        "popover": {
                            "Convert to": "Преобразовать в"
                        }
                    },
                    toolNames: {
                        "Text": "Текст",
                        "Heading": "Заголовок",
                        "List": "Список",
                        "Quote": "Цитата",
                        "Code": "Код",
                        "Delimiter": "Разделитель",
                        "Warning": "Предупреждение",
                        "Table": "Таблица",
                        "Link": "Ссылка",
                        "Image": "Изображение",
                        "Embed": "Встраивание",
                        "Ordered List": "Нумерованный список",
                        "Unordered List": "Маркированный список",
                        "Responsive Image": "Изображение",
                        "Responsive Gallery": "Галерея",
                        "Video with poster": "Видео с постером",
                        "Checklist": "Чек-лист",
                        // Переводы для inline tools
                        "Bold": "Жирный",
                        "Italic": "Курсив",
                        "Marker": "Маркер",
                        "Inline_code": "Инлайн код",
                        "Underline": "Подчеркивание",
                        "Strikethrough": "Зачеркнутый",
                        "Subscript": "Подстрочный",
                        "Superscript": "Надстрочный",
                        "Tooltip": "Подсказка",
                        "Hyperlink": "Гиперссылка",
                        "Numbered_list": "Нумерованный список",
                        "Unordered_list": "Маркированный список",
                    },
                    tools: {
                        "paragraph": {
                            "Placeholder": "Введите текст"
                        },
                        "header": {
                            "Heading": "Заголовок"
                        },
                        "list": {
                            "Ordered": "Нумерованный",
                            "Unordered": "Маркированный",
                            "Placeholder": "Введите текст",
                            "Start with": "Начать с",
                            "Counter type": "Тип счетчика",
                            "Numeric": "Числовой",
                            "Lower Roman": "Римские (строчные)",
                            "Upper Roman": "Римские (заглавные)",
                            "Lower Alpha": "Буквенный (строчные)",
                            "Upper Alpha": "Буквенный (заглавные)"
                        },
                        "quote": {
                            "Text": "Текст цитаты",
                            "Caption": "Автор"
                        },
                        "code": {
                            "Enter a code": "Введите код"
                        },
                        "warning": {
                            "Title": "Заголовок",
                            "Message": "Сообщение"
                        },
                        "table": {
                            "Add column to left": "Добавить колонку слева",
                            "Add column to right": "Добавить колонку справа",
                            "Delete column": "Удалить колонку",
                            "Add row above": "Добавить строку сверху",
                            "Add row below": "Добавить строку снизу",
                            "Delete row": "Удалить строку",
                            "With headings": "С заголовками",
                            "Without headings": "Без заголовков"
                        },
                        "link": {
                            "Add a link": "Добавить ссылку"
                        },
                        "image": {
                            "Caption": "Подпись",
                            "Select an Image": "Выберите изображение",
                            "With border": "С рамкой",
                            "Stretch image": "Растянуть изображение",
                            "With background": "С фоном"
                        },
                        "embed": {
                            "Enter a caption": "Введите подпись",
                            "Caption": "Подпись"
                        }
                    },
                    blockTunes: {
                        "delete": {
                            "Delete": "Удалить",
                            "Click to delete": "Нажмите для удаления"
                        },
                        "moveUp": {
                            "Move up": "Переместить вверх"
                        },
                        "moveDown": {
                            "Move down": "Переместить вниз"
                        }
                    },
                }
            },
            tools: allTools,
            tunes: ['anchorTune'],
            data: this.contentValue ? JSON.parse(this.contentValue) : {},
            onChange: async () => {
                const output = this.getData();
                output.then((p) => {
                    if (document.getElementById(this.inputValue)) {
                        document.getElementById(this.inputValue).value = JSON.stringify(p);
                    }
                })
            }
        });
    }

    async getData()
    {
        return await this.editor.save();
    }

    _getTools()
    {
        let newTool = {}
        for (let h in this.toolsValue) {
            let toolData = this.toolsValue[h];

            if (!toolData || typeof toolData !== 'object') {
                console.warn(`EditorJS: Invalid tool data for key "${h}"`);
                continue;
            }

            let className = toolData.class;

            if (!className) {
                console.warn(`EditorJS: Tool class not found for key "${h}"`);
                continue;
            }

            let classObj = this._getMapClass(className);

            if (!classObj) {
                console.warn(`EditorJS: Tool class "${className}" not found in mapClasses for key "${h}"`);
                continue;
            }

            let objTmp = { ...toolData };
            objTmp.class = classObj;

            newTool[h] = objTmp
        }

        return newTool;
    }

    _getMapClass(name)
    {
        const mapClasses = {
            "Header": Header,
            "CodeTool": CodeTool,
            "Delimiter": Delimiter,
            "Embed": Embed,
            "ImageTool": ImageTool,
            "InlineCode": InlineCode,
            "List": List,
            "Marker": Marker,
            "Quote": Quote,
            "Warning": Warning,
            "ResponsiveImage": ResponsiveImageTool,
            "ResponsiveGallery": ResponsiveGalleryTool,
            "VideoPoster": VideoPosterTool,
            "InlineDocument": InlineDocumentTool,
            "CustomTable": CustomTableTool,
            "Underline" : Underline,
            "Superscript" : Superscript,
            "Subscript" : Subscript,
            "Strikethrough" : Strikethrough,
            "Anchor": AnchorTune,
            "Tooltip": Tooltip,
            "UnorderedList": UnorderedListTool,
            "NumberedList": NumberedListTool,
            "EmbedVk": EmbedVkTool,
            "EmbedRutube": EmbedRutubeTool,
        }

        return mapClasses[name]
    }
}
