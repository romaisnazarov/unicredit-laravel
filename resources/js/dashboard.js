import LanguageController from "./controllers/language"
import EditorController from "./controllers/editor";
import ZaryadSortableController from "./controllers/zaryad-sortable";
import SlugController from "./controllers/slug";
import PageTreeController from "./controllers/page-tree";
import DocumentUploadController from "./controllers/document-upload";

application.register("language", LanguageController);
application.register("editor", EditorController);
application.register("zaryad-sortable", ZaryadSortableController);
application.register("slug", SlugController)
application.register("page_tree", PageTreeController);
application.register("document-upload", DocumentUploadController);
