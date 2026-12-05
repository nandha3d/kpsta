<?php echo form_open('#', ['autocomplete' => 'off', 'id' => "save", "data-href" => isset($url) ? $url : '', 'data-href-add' => $addUrl]) ?>
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel"><?php echo $title ?></h4>
    <div class="modal-loading-bar"></div>
</div>
<div class="modal-body">
    <?php if (isset($error)) { ?>
        <div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> Error !</h4> <?php echo $error ?>
        </div>
    <?php } else if (validation_errors()) { ?>
        <div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> Error!</h4> <?php echo validation_errors() ?>
        </div>
    <?php } ?>

    <?php $class = form_error('position') ? 'form-group has-error' : 'form-group' ?>
    <div class="<?php echo $class ?>">
        <label>Position</label>
        <?php $formValues['position'] = isset($formValues['position']) ? $formValues['position'] : 25; ?>
        <?php echo form_dropdown('position', array_combine(range(1, 5), array_values(range(1, 5))), $formValues['position'], 'class="form-control" style="width: 100%;"'); ?>
    </div>

    <?php $class = form_error('description') ? 'form-group has-error' : 'form-group' ?>
    <div class="<?php echo $class ?>">
        <label>Description</label>
        <input class="form-control" name="description" placeholder="Enter Description" value="<?php echo isset($formValues['description']) ? htmlspecialchars($formValues['description'], ENT_QUOTES, 'UTF-8') : '' ?>" required="required">
    </div>

    <?php $class = form_error('content') ? 'form-group has-error' : 'form-group' ?>
    <div class="<?php echo $class ?>">
        <label for="photo">Select Photo</label>

        <div class="file-input file-input-new">
            <div class="input-group file-caption-main">
                <div class="form-control file-caption kv-fileinput-caption" tabindex="500">
                    <div class="file-caption-name" title=""></div>
                </div>

                <div class="input-group-btn">
                    <button class="btn btn-default fileinput-remove fileinput-remove-button" title="Clear selected files" tabindex="500" type="button"><i class="glyphicon glyphicon-trash"></i> <span class="hidden-xs">Remove</span></button>
                    <div class="btn btn-primary btn-file" tabindex="500"><i class="glyphicon glyphicon-folder-open"></i>&nbsp; <span class="hidden-xs">Browse …</span><input type="file" accept=".jpg,.jpeg,.png,.gif,.webp,image/*" class="file" name="image"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 10px;">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px;">
            <span id="rgCropStatus" style="font-size:12px; font-weight:600; color:#0f766e;">Full image selected (no crop)</span>
            <button type="button" id="rgResetFullBtn" class="btn btn-xs btn-default" style="border-radius:4px; font-weight:600;">
                <i class="fa fa-expand"></i> Use Full Picture (Reset Crop)
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="form-group">
                <label class="col-md-12" style="padding-left:0;">Original Image <small class="text-muted">(drag handles only if you want to crop)</small></label>
                <div class="pull-left thumbnail-div rg-thumbnail-div" style="position:relative; display:inline-block; max-width:100%; padding:8px; overflow:visible; text-align:left;">
                    <img src="<?php echo !empty($formValues['image']) ? base_url(REACTION_GALLERY_IMAGES . '/' . $formValues['image']) . '?t=' . time() : '' ?>" id="thumbnail" style="max-width:100%; max-height:240px; width:auto; height:auto; display:block;" alt="" />
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="form-group">
                <label class="col-md-12" style="padding-left:0;">Preview</label>
                <div id="rgPreviewOuter" style="width:180px; height:240px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; border:1px solid #cbd5e1; border-radius:6px; padding:4px;">
                    <div id="rgPreviewFrame" style="position:relative; overflow:hidden; width:170px; height:230px; background:#ffffff;" class="thumbnail_preview_loader">
                        <img style="position:relative; max-width:none !important; display:block;" id="thumbnail_preview" src="<?php echo !empty($formValues['image']) ? base_url(REACTION_GALLERY_IMAGES . '/' . $formValues['image']) . '?t=' . time() : '' ?>" alt="" />
                    </div>
                </div>
                <input type="hidden" name="apply_crop" id="apply_crop" value="0">
                <input type="hidden" id="x1" value="0">
                <input type="hidden" id="y1" value="0">
                <input type="hidden" id="x2" value="0">
                <input type="hidden" id="y2" value="0">
                <input type="hidden" id="w" value="0">
                <input type="hidden" id="h" value="0">
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="content">Published</label>
        <div class="btn-group margin" data-toggle="buttons">
            <label class="btn btn-default <?php echo (isset($formValues['is_publish']) && $formValues['is_publish'] == 1) ? 'active' : '' ?>" data-active-class="success">
                <input type="radio" name="is_publish" value="1" autocomplete="off" <?php echo (isset($formValues['is_publish']) && $formValues['is_publish'] == 1) ? 'checked' : '' ?>> Yes
            </label>
            <label class="btn btn-default <?php echo (isset($formValues['is_publish']) && $formValues['is_publish'] == 0) ? 'active' : '' ?>" data-active-class="danger">
                <input type="radio" name="is_publish" value="0" id="option2" autocomplete="off" <?php echo (isset($formValues['is_publish']) && $formValues['is_publish'] == 0) ? 'checked' : '' ?>> No
            </label>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times text-danger"></i> Close</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
</div>
<?php echo form_close(); ?>
