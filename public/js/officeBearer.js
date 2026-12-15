var imageWidthThumb = 173;
var imageHeightThumb = 214;

$(function () {
    $('.category-search').select2().on("change", function (e) {
        seach(0);
    });

    $('body').on('change', '.filter-control', function () {
        seach(0);
    });

    $('body').on('click', '#btn-reset-filters', function () {
        $('input[name="search"]').val('');
        $('.category-search').val(null).trigger('change');
        $('select[name="level-search"]').val('');
        $('select[name="district-search"]').val('');
        $('select[name="former-search"]').val('');
        $('select[name="publish-search"]').val('');
        $('select[name="sort-search"]').val('position-asc');
        seach(0);
    });

    // Initialize designation select with tags enabled so users can create new ones
    if ($('.select2-category').length) {
        $('.select2-category').select2({
            tags: true,
            dropdownParent: $('#modal')
        });
    }
});

//search
$("body").on('keyup', 'input[name="search"]', function (e) {
    seach(0);
});

$("body").on('click', 'button[name="search"], button[name="btn-search"]', function (e) {
    seach(0);
});

var ajax_request;
function seach(_page) {
    var _page = _page || 0;
    var search = $('input[name="search"]').val();
    var _category = $('.category-search').select2("val");
    _category = Array.isArray(_category) ? _category.join(',') : (_category || '');

    var level = $('select[name="level-search"]').val() || '';
    var district = $('select[name="district-search"]').val() || '';
    var is_former = $('select[name="former-search"]').val() || '';
    var is_publish = $('select[name="publish-search"]').val() || '';
    var sort = $('select[name="sort-search"]').val() || 'position-asc';

    if (typeof ajax_request !== 'undefined') {
        ajax_request.abort();
    }
    ajax_request = $.ajax({
        url: $('input[name="search"]').data('href'),
        type: 'GET',
        dataType: 'JSON',
        data: {
            search: search,
            designation: _category,
            level: level,
            district: district,
            is_former: is_former,
            is_publish: is_publish,
            sort: sort,
            page: _page
        },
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
        data: {'publish': publish},
        context: this,
        success: function () {
            $(_label).removeSpinner();
            if (publish == 1) {
                $(_label).append('<span>Yes</span>');
            } else {
                $(_label).append('<span>No</span>');
            }
        }
    });
    return false;
});



//upload  pdf file
$("body").on('change', '#modal input[name="image"]', function (e) {
    var formData = new FormData();
    formData.append('file', $('input[type=file]')[0].files[0]);
    if (formData) {
        $("body").find('#modal .file-caption-name').html('<i class="glyphicon glyphicon-file"></i> ' + this.value);
        $("body").find('#modal .file-caption-name').attr('title', this.value);
    }
});

$("body").on('change', '#modal input[name="image"]', function (e) {
    $("body").find('#modal .file-caption-name').html('<i class="glyphicon glyphicon-file"></i> ' + this.value);
    if (this.files && this.files[0]) {
        //Remove existing image Area seletion
        $('#modal').find('#thumbnail').imgAreaSelect({remove: true, hide: true});
        //Remove Existing Image from the Div
        $('#thumbnail, #thumbnail_preview').removeAttr('src');

        //loader on Preview Div
        $("#modal .thumbnail_preview_loader").prepend('<i class="fa fa-spinner fa-spin"></i>');

        //create Preview of selected Image
        var reader = new FileReader();
        reader.onload = function (ev) {
            var $thumb = $('#modal').find('#thumbnail');
            $thumb.off('load.obCrop').one('load.obCrop', function () {
                $("#modal .thumbnail_preview_loader").find('i').remove();
                initCropperOnThumbnail();
            });
            $thumb.attr('src', ev.target.result);
            $('#thumbnail_preview').attr('src', ev.target.result);
            if ($thumb[0].complete && $thumb[0].naturalWidth > 0) {
                $thumb.off('load.obCrop');
                $("#modal .thumbnail_preview_loader").find('i').remove();
                initCropperOnThumbnail();
            }
        };
        reader.readAsDataURL(this.files[0]);
    }
});

$('body').on('click', '#modal #btnSelectFullPhoto', function () {
    initCropperOnThumbnail();
});

function initCropperOnThumbnail() {
    var $thumb = $('#modal').find('#thumbnail');
    if (!$thumb.length || !$thumb.attr('src')) return;

    // Remove any previous instance first
    $thumb.imgAreaSelect({remove: true, hide: true});

    var curW = $thumb.width();
    var curH = $thumb.height();
    if (!curW || !curH) return;

    var $container = $thumb.closest('.thumbnail-div');

    $thumb.imgAreaSelect({
        x1: 0,
        y1: 0,
        x2: Math.round(curW),
        y2: Math.round(curH),
        handles: true,
        minWidth: 30,
        minHeight: 30,
        show: true,
        parent: $container.length ? $container : $('.modal-content-form'),
        onSelectChange: preview,
        onSelectEnd: preview,
        onInit: function(img, sel) {
            preview(img, sel);
        }
    });
    preview($thumb[0], { x1: 0, y1: 0, width: curW, height: curH });
}

//create a preview of the selection
function preview(img, selection) {
    if (!selection || !selection.width || !selection.height) return;

    var $thumb = $('#modal').find('#thumbnail');
    var current_width = $thumb.width();
    var current_height = $thumb.height();
    if (!current_width || !current_height) return;

    var fitScale = Math.min(imageWidthThumb / selection.width, imageHeightThumb / selection.height);
    var $loader = $('#modal').find('.thumbnail_preview_loader');
    $loader.css({
        width: Math.max(24, Math.round(selection.width * fitScale)) + 'px',
        height: Math.max(24, Math.round(selection.height * fitScale)) + 'px'
    });

    $('#modal').find('#thumbnail_preview').css({
        width: Math.round(fitScale * current_width) + 'px',
        height: Math.round(fitScale * current_height) + 'px',
        marginLeft: '-' + Math.round(fitScale * selection.x1) + 'px',
        marginTop: '-' + Math.round(fitScale * selection.y1) + 'px'
    });
    $('#x1').val(Math.round(selection.x1));
    $('#y1').val(Math.round(selection.y1));
    $('#x2').val(Math.round(current_width));
    $('#y2').val(Math.round(current_height));
    $('#w').val(Math.round(selection.width));
    $('#h').val(Math.round(selection.height));
}





$("body").on('submit', '#modal #save', function (e) {
    var formData = new FormData(this);
    formData.append('x1', $('#x1').val());
    formData.append('y1', $('#y1').val());
    formData.append('x2', $('#x2').val());
    formData.append('y2', $('#y2').val());
    formData.append('w', $('#w').val());
    formData.append('h', $('#h').val());
    
    if (formData) {
        var _btnFile = $(this).find('button[type="submit"]');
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
                    $('#modal').find('#thumbnail').removeAttr('src');
                    $('#modal').find('#thumbnail_preview').removeAttr('src');
                    $('#modal').find('#thumbnail').imgAreaSelect({remove: true});

                    $('#table-content').html(result.content);
                    $('#modal').modal('hide');
                    $('#table-content').find("[data-tr='" + result.lastId + "']").effect("highlight", {color: '#00a65a'}, 2000);

                    //$("body").find('#modal .file-input').removeClass('file-input-new');
                    //$("body").find('#modal input[name="pdfName"]').val(result.data.file_name);
                } else {
                    $("body").find('#modal form').replaceWith(result.form);
                }
            },
            error: function(xhr, status, error) {
                $(_btnFile).removeSpinner();
                alert("An error occurred: " + xhr.responseText);
                console.error(xhr.responseText);
            }
        });
    }
    return false;
});



$("body").on('click', '.edit', function (e) {
    var $btn = $(this);
    if ($btn.hasClass('disabled')) return false;
    $btn.addClass('disabled').addSpinner();
    
    $btn.closest("tr").effect("highlight", {color: '#ecf0f5'}, 1000);
    $.ajax({
        url: $btn.data('href'),
        type: 'POST',
        dataType: 'json',
        success: function (result) {
            $btn.removeClass('disabled').removeSpinner();
            if (result.code == 'success') {
                $("body .modal-content-form").html(result.form);
                if ($('.select2-category').length) {
                    $('.select2-category').select2({
                        tags: true,
                        dropdownParent: $('#modal')
                    });
                }
                $('#modal').modal({show: true});

                $('#modal').one('shown.bs.modal', function (e) {
                    var image = new Image();
                    image.onload = function() {
                        initCropperOnThumbnail();
                    };
                    var src = $('#modal').find('#thumbnail').attr('src');
                    if (src) {
                        image.src = src;
                        if (image.complete) {
                            initCropperOnThumbnail();
                        }
                    }
                });
            }
        },
        error: function() {
            $btn.removeClass('disabled').removeSpinner();
        }
    });
    return false;
});



$('#modal').on('show.bs.modal', function (e) {
    $clickedButton = $(e.relatedTarget).data('id');
    if ($clickedButton === 'new') {
        $('#modal').find('#thumbnail').imgAreaSelect({remove: true, hide: true});
        $('#thumbnail , #thumbnail_preview').removeAttr('src');
    }
});

$('#modal').on('hidden.bs.modal', function (e) {
    $('#modal').find('#thumbnail').imgAreaSelect({remove: true, hide: true});
    $('#thumbnail , #thumbnail_preview').removeAttr('src');
});




//delete 
$('.confirmation-modal').on('show.bs.modal', function (e) {
    $(e.target).off('click', '.delete');
    $(e.target).find('.modal-title').text($(e.relatedTarget).data('message'));
    var _href = $(e.relatedTarget).data('href');
    $(e.target).on('click', '.delete', function () {
        var _label = $($(e.target).find('.delete'));
        $(_label).addSpinner();
        $.ajax({
            url: _href,
            type: 'GET',
            dataType: 'json',
            context: this,
            success: function (result) {
                $(_label).removeSpinner();
                if (result.code === 'success') {
                    $('#table-content').html(result.content);
                    $('.confirmation-modal').modal('hide');
                    //var _tr = $('#table-content').find("[data-tr='" + result.lastId + "']");
                    //$(_tr).effect("highlight", {color: '#ac2925'}, 1000).remove();
                } else {
                    $("body").find('#modal form').replaceWith(result.form);
                }
            }
        });
        return false;
    });
});