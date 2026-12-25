# DropzoneJS example #1

DropzoneJS example with everything you will need, translations, custom preview and a powerful PHP code to handle upload/delete the file

**Read the [full article](https://onyxdev.net/snippets-item/dropzonejs-example-with-translations-custom-preview-and-upload-delete-file-with-php/) on [**Onyxdev**](https://onyxdev.net/)**

**If you copied `file-upload.php` from here before, please replace it.** The old one has `$delete_file = 0;` near the top. It trusted the file name and the path that the browser sends, and that is not safe on a real website. Take the new file, add `uploads/.htaccess`, and have a look in your uploads folder for files you don't know. The Javascript didn't change.

DropzoneJS has been around for a couple of years now, and various features can be used in clever ways. I wanted here to share with you a full example with DropzoneJS and what you can do with it, made nice and easy including the PHP function to handle the file upload and delete from server.

For those who didn’t hear about it, DropzoneJS is an open source library that provides drag’n’drop file uploads with image previews.
It’s lightweight, doesn’t depend on any other library (like jQuery) and is highly customizable.
You can read it’s docs on their website [http://www.dropzonejs.com/](http://www.dropzonejs.com/)

## Features:

-   Upload files to your server with drag and drop.
-   Well commented and organized Javascript and PHP code that lights your way.
-   Thumbnails.
-   PHP validation that handles:

    -   Upload or delete files.
    -   Check what is really inside a file, not only its extension, and its size.
    -   Give every file a new name made by the server.
    -   Check if the upload folder exists and if we can write on it.
    -   Delete only the files that the same visitor has uploaded.

-   Messages translations.
-   Custom preview for uploaded files.
-   And it’s responsive.

## Before you use it on a real website

-   `uploads/.htaccess` lets nobody open or run anything in the uploads folder from the web. Apache and LiteSpeed read it; on nginx, deny the folder in the server's config. To check it, open any file of that folder in your browser: the answer has to be 403.
-   PHP has its own limits, `upload_max_filesize` and `post_max_size`. They have to be at least as big as `maxFilesize` in `scripts.js`.
-   Everyone who can open the page can upload. Put it behind a login if you can.
-   The random name of a file is also the key to delete it, and only the visitor who uploaded it gets to know it. So don't show these names to anybody else, and keep the uploads folder closed.

## Credits

[Dropzone.js](http://dropzonejs.com/)<br />
[jQuery 😀](http://jquery.com/)<br />
[Bootstrap](https://getbootstrap.com/)<br />
[Font Awesome](http://fontawesome.io/)<br />
[Open Sans font](https://fonts.google.com/specimen/Open+Sans)

## `Stay safe 😷`
