<script>
  let field = "<?php echo e($field_id ?? ''); ?>";
  CKEDITOR.replace(field, {
    toolbarGroups: [
        { name: 'basicstyles', groups: ['basicstyles', 'cleanup'] },
        { name: 'paragraph', groups: ['list', 'indent', 'align'] },
        { name: 'styles', groups: ['styles'] },
        { name: 'colors', groups: ['colors'] },
        { name: 'clipboard', groups: ['undo', 'redo'] },
        { name: 'others', groups: ['others'] }
    ],
    removeButtons: 'Cut,Copy,Paste,PasteText,PasteFromWord,Anchor,Subscript,Superscript,Table,HorizontalRule,SpecialChar,Image,Link,Unlink,Maximize,Source,About,Save,Templates,NewPage,Preview,Print,Styles,Font,FontSize,CopyFormatting,RemoveFormat,Blockquote',
    format_tags: 'p;h1;h2;h3;pre',
    removeDialogTabs: 'image:advanced;link:advanced',
    extraCss: '.cke_toolbar a.cke_button { padding: 4px 8px; margin: 0 2px; }',
    toolbar: [
        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
        { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Outdent', 'Indent', 'JustifyLeft', 'JustifyCenter', 'JustifyRight'] },
        { name: 'styles', items: ['Format'] },
        { name: 'colors', items: ['TextColor', 'BGColor'] },
        { name: 'clipboard', items: ['Undo', 'Redo'] },
        { name: 'others', items: ['-'] },
    ]
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/fields/basic-ckeditor.blade.php ENDPATH**/ ?>