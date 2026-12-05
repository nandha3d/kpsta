var rgPreviewMaxW = 170;
var rgPreviewMaxH = 230;

$(function () {
    $('.category-search').select2().on("change", function () {
        seach(0);
    });
});

// Search
$("body").on('keyup', 'input[name="search"]', function () {
    var _val = $.trim($(this).val());
    if (_val) {
        seach(0);
    }
});

$("body").on('click', 'button[name="search"]', function () {
    seach(0);
});

var ajax_request;
function seach(_page) {
    var search = $('input[name="search"]').val();
    var _category = $('.category-search').select2("val");
    _category = _category ? _category.join(',') : '';

    if (typeof ajax_request !== 'undefined') {
        ajax_request.abort();
    }
    ajax_request = $.ajax({
        url: $('input[name="search"]').data('href'),
        type: 'GET',
        dataType: 'JSON',
        data: { search: search, designation: _category, page: _page },
        success: function (result) {
            if (result.code == 'success') {
                $('#table-content').html(result.content);
            }
            if (result.newUrl !== "undefined") {
                window.history.pushState("object or string", "KPSTA", result.newUrl);
            }
        }
    });
}

$('body').on('click', '.pagination a', function (e) {
    e.preventDefault();
    var page = getUrlParamByName('page', $(this).attr("href"));
    seach(page);
    return false;
});

$("body").on('change', 'table input[name="publish"]', function () {
    var publish = $(this).val();
    var _label = $(this).closest('label');
    $(_label).find('span').remove();
    $(_label).addSpinner();
    $.ajax({
        url: $(this).closest('.publish').data('href'),
        type: 'GET',
        dataType: 'json',
        data: { publish: publish },
        context: this,
        success: function () {
            $(_label).removeSpinner();
            $(_label).append(publish == 1 ? '<span>Yes</span>' : '<span>No</span>');
        }
    });
    return false;
});

function destroyReactionCropper() {
    var $thumb = $('#modal').find('#thumbnail');
    if ($thumb.length && $thumb.data('imgAreaSelect')) {
        try {
            $thumb.imgAreaSelect({ remove: true, hide: true });
        } catch (err) {
            $('.imgareaselect-outer, .imgareaselect-selection, .imgareaselect-border1, .imgareaselect-border2, .imgareaselect-border3, .imgareaselect-border4, .imgareaselect-handle').remove();
        }
    }
}

function updatePreview(img, selection) {
    var $thumb = $('#modal').find('#thumbnail');
    var $preview = $('#modal').find('#thumbnail_preview');
    var $frame = $('#modal').find('#rgPreviewFrame');
    var curW = $thumb.width();
    var curH = $thumb.height();
    if (!curW || !curH) return;

    var selW = (selection && selection.width > 0) ? selection.width : curW;
    var selH = (selection && selection.height > 0) ? selection.height : curH;
    var selX = (selection && selection.width > 0) ? selection.x1 : 0;
    var selY = (selection && selection.height > 0) ? selection.y1 : 0;

    // Fit preview frame proportionally inside 170x230 so the selected crop fills 100% with zero dead gap
    var fitScale = Math.min(rgPreviewMaxW / selW, rgPreviewMaxH / selH);
    var frameW = Math.max(24, Math.round(selW * fitScale));
    var frameH = Math.max(24, Math.round(selH * fitScale));
    $frame.css({ width: frameW + 'px', height: frameH + 'px' });

    $preview.css({
        width: Math.round(curW * fitScale) + 'px',
        height: Math.round(curH * fitScale) + 'px',
        marginLeft: '-' + Math.round(selX * fitScale) + 'px',
        marginTop: '-' + Math.round(selY * fitScale) + 'px'
    });

    $('#x1').val(Math.round(selX));
    $('#y1').val(Math.round(selY));
    $('#x2').val(Math.round(curW));
    $('#y2').val(Math.round(curH));
    $('#w').val(Math.round(selW));
    $('#h').val(Math.round(selH));

    var isFull = (selX <= 2 && selY <= 2 && selW >= curW - 4 && selH >= curH - 4);
    $('#apply_crop').val(isFull ? '0' : '1');
    $('#rgCropStatus')
        .text(isFull ? 'Full image selected (no crop)' : 'Custom crop active (' + Math.round(selW) + ' × ' + Math.round(selH) + ' preview px)')
        .css('color', isFull ? '#0f766e' : '#c2410c');
}

function initReactionCropper() {
    var $thumb = $('#modal').find('#thumbnail');
    if (!$thumb.length || !$thumb.attr('src')) return;

    var setup = function () {
        var curW = $thumb.width();
        var curH = $thumb.height();
        if (!curW || !curH) return;

        destroyReactionCropper();
        $('#apply_crop').val('0');

        // Initialize with full image selected and freeform aspect ratio (no 100:141 distortion or max-px lock)
        var $container = $thumb.closest('.thumbnail-div');
        $thumb.imgAreaSelect({
            x1: 0,
            y1: 0,
            x2: Math.round(curW),
            y2: Math.round(curH),
            handles: true,
            minWidth: 20,
            minHeight: 20,
            parent: $container.length ? $container : $('.modal-body'),
            show: true,
            onInit: updatePreview,
            onSelectChange: updatePreview,
            onSelectEnd: updatePreview
        });
        updatePreview($thumb[0], { x1: 0, y1: 0, width: curW, height: curH });
    };

    if ($thumb[0].complete && $thumb[0].naturalWidth > 0) {
        setup();
    } else {
        $thumb.off('load.rgCrop').one('load.rgCrop', setup);
    }
}

// Reset crop back to full image cleanly
$("body").on('click', '#modal #rgResetFullBtn', function () {
    initReactionCropper();
});

// Remove selected file cleanly
$("body").on('click', '#modal .fileinput-remove-button', function () {
    var $fileInput = $('#modal input[name="image"]');
    $fileInput.val('');
    $('#modal .file-caption-name').html('').attr('title', '');
    destroyReactionCropper();
    $('#modal #thumbnail, #modal #thumbnail_preview').removeAttr('src');
    $('#apply_crop').val('0');
    $('#rgCropStatus').text('No image selected').css('color', '#64748b');
});

// Single unified file selection handler
$("body").on('change', '#modal input[name="image"]', function () {
    var $caption = $('#modal .file-caption-name');
    $caption.html('<i class="glyphicon glyphicon-file"></i> ' + this.value).attr('title', this.value);

    if (this.files && this.files[0]) {
        var $thumbnail = $('#modal').find('#thumbnail');
        var $thumbnailPreview = $('#modal').find('#thumbnail_preview');
        destroyReactionCropper();

        var reader = new FileReader();
        reader.onload = function (ev) {
            $thumbnail.attr('src', ev.target.result);
            $thumbnailPreview.attr('src', ev.target.result);
            initReactionCropper();
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Save add / edit form
$("body").on('submit', '#modal #save', function () {
    var formData = new FormData();
    var fileEl = $('#modal input[name="image"]')[0];
    if (fileEl && fileEl.files && fileEl.files[0]) {
        formData.append('image', fileEl.files[0]);
    }
    formData.append('apply_crop', $('#apply_crop').val() || '0');
    formData.append('x1', $('#x1').val() || '0');
    formData.append('y1', $('#y1').val() || '0');
    formData.append('x2', $('#x2').val() || '0');
    formData.append('y2', $('#y2').val() || '0');
    formData.append('w', $('#w').val() || '0');
    formData.append('h', $('#h').val() || '0');

    $($(this).serializeArray()).each(function (key, field) {
        if (field.name !== 'apply_crop') {
            formData.append(field.name, field.value);
        }
    });

    var _btnFile = $(this).find('button[type="submit"], #save');
    $(_btnFile).addSpinner();
    $.ajax({
        url: $(this).data('href'),
        type: 'POST',
        dataType: 'json',
        data: formData,
        processData: false,
        contentType: false,
        success: function (result) {
            $(_btnFile).removeSpinner();
            if (result.code == 'success') {
                destroyReactionCropper();
                $('#modal').find('#thumbnail, #thumbnail_preview').removeAttr('src');
                $('#table-content').html(result.content);
                $('#modal').modal('hide');
                $('#table-content').find("[data-tr='" + result.lastId + "']").effect("highlight", { color: '#00a65a' }, 2000);
            } else {
                $("body").find('#modal form').replaceWith(result.form);
                initReactionCropper();
            }
        },
        error: function (xhr, status, error) {
            $(_btnFile).removeSpinner();
            console.error('Reaction gallery save error:', xhr.responseText);
            alert("Error saving: " + (xhr.status ? xhr.status + ' ' : '') + error);
        }
    });
    return false;
});

// Edit modal loader
$("body").on('click', '.edit', function () {
    $(this).closest("tr").effect("highlight", { color: '#ecf0f5' }, 1000);
    $.ajax({
        url: $(this).data('href'),
        type: 'POST',
        dataType: 'json',
        success: function (result) {
            if (result.code == 'success') {
                destroyReactionCropper();
                $("body").find(".modal-content-form").html(result.form);
                $('#modal').off('shown.bs.modal.rgCrop').one('shown.bs.modal.rgCrop', function () {
                    initReactionCropper();
                });
                $('#modal').modal({ show: true });
            }
        }
    });
    return false;
});

$('#modal').on('show.bs.modal', function (e) {
    if (e.relatedTarget && $(e.relatedTarget).data('id') === 'new') {
        destroyReactionCropper();
        $('#thumbnail, #thumbnail_preview').removeAttr('src');
        $('#apply_crop').val('0');
        $('#rgCropStatus').text('Full image selected (no crop)').css('color', '#0f766e');
    }
});

$('#modal').on('hidden.bs.modal', function () {
    destroyReactionCropper();
    $('#thumbnail, #thumbnail_preview').removeAttr('src');
});

$('.confirmation-modal').on('show.bs.modal', function (e) {
    $(e.target).off('click', '.delete');
    $(e.target).find('.modal-title').text($(e.relatedTarget).data('message'));
    var _href = $(e.relatedTarget).data('href');
    $(e.target).on('click', '.delete', function () {
        var _label = $($(e.target).find('.delete'));
        $(_label).addSpinner();
        $.ajax({
            url: _href + '?page=' + getUrlParamByName('page'),
            type: 'GET',
            dataType: 'json',
            context: this,
            success: function (result) {
                $(_label).removeSpinner();
                if (result.code === 'success') {
                    $('#table-content').html(result.content);
                    $('.confirmation-modal').modal('hide');
                }
            }
        });
        return false;
    });
});
