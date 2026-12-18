// Turn on the browser's built-in spell check for every TinyMCE editor on the site.
// contextmenu: false lets right-click show the browser's spelling suggestions instead of TinyMCE's menu.
// Loaded with defer right after tinymce.min.js, so it runs before any editor is set up in $(document).ready().
if (window.tinymce) {
    tinymce.overrideDefaults({
        browser_spellcheck: true,
        contextmenu: false,
    });
}
