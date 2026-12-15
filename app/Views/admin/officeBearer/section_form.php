<?php
$section = $section ?? 'state';
$sectionMeta = $sectionMeta ?? [];
$formValues = is_array($formValues ?? null) ? $formValues : [];
$activeRole = $activeRole ?? '';
$activeDistrict = $activeDistrict ?? '';
$defaultDesignation = $defaultDesignation ?? '';
$defaultPosition = $defaultPosition ?? ($section === 'former' ? '' : 25);
$allDesignations = $allDesignations ?? [];

echo form_open('#', [
    'autocomplete' => 'off',
    'id' => 'save',
    'data-href' => isset($url) ? $url : '',
    'data-href-add' => $addUrl ?? '',
    'data-section' => $section,
    'data-default-designation' => $defaultDesignation,
    'data-default-district' => $activeDistrict,
    'data-default-position' => $defaultPosition,
]);
?>
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
    <h4 class="modal-title" id="myModalLabel"><?php echo html_escape($title ?? 'Add'); ?></h4>
    <div class="modal-loading-bar"></div>
</div>
<div class="modal-body">
    <input type="hidden" name="active_role" class="has-default-select" value="<?php echo html_escape($activeRole); ?>">
    <input type="hidden" name="active_district" class="has-default-select" value="<?php echo html_escape($activeDistrict); ?>">

    <!-- Locked Section Banner so editors never mix State, Former State, and District leaders -->
    <div class="alert" style="background: #eef2ff; border-left: 4px solid #6366f1; color: #312e81; padding: 9px 14px; margin-bottom: 16px; border-radius: 6px; font-size: 13px;">
        <strong>Section:</strong> <?php echo html_escape($sectionMeta['badge'] ?? ($sectionMeta['title'] ?? '')); ?>
        <span class="text-muted" style="margin-left: 8px; font-size: 12px;">(Entries saved here stay strictly inside <?php echo html_escape($sectionMeta['title'] ?? ''); ?>.)</span>
    </div>

    <?php if (isset($formValues['error'])) { ?>
        <div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> Error!</h4> <?php echo $formValues['error']; ?>
        </div>
    <?php }
    if (validation_errors()) { ?>
        <div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> Error!</h4> <?php echo validation_errors(); ?>
        </div>
    <?php } ?>

    <div class="row">
        <div class="<?php echo $section === 'district' ? 'col-md-6' : 'col-md-12'; ?>">
            <div class="<?php echo form_error('designation') ? 'form-group has-error' : 'form-group'; ?>">
                <label for="section_designation">Role / Designation *</label>
                <?php
                $selectedDesig = isset($formValues['designation']) ? $formValues['designation'] : $defaultDesignation;
                echo form_dropdown(
                    'designation',
                    $designation ?? [],
                    $selectedDesig,
                    'class="form-control has-default-select" id="section_designation" required="required" style="width: 100%;"'
                );
                ?>
            </div>
        </div>

        <?php if ($section === 'district') { ?>
            <div class="col-md-6">
                <div class="<?php echo form_error('section_heading') ? 'form-group has-error' : 'form-group'; ?>">
                    <label for="section_district">District *</label>
                    <?php
                    $selectedDist = isset($formValues['section_heading']) && $formValues['section_heading'] !== ''
                        ? $formValues['section_heading']
                        : $activeDistrict;
                    echo form_dropdown(
                        'section_heading',
                        $districts ?? [],
                        $selectedDist,
                        'class="form-control has-default-select" id="section_district" required="required" style="width: 100%;"'
                    );
                    ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="<?php echo form_error('name') ? 'form-group has-error' : 'form-group'; ?>">
                <label for="name">Leader Name *</label>
                <input class="form-control" name="name" placeholder="Enter Full Name" value="<?php echo html_escape((string)($formValues['name'] ?? '')); ?>" required="required">
            </div>
        </div>
        <div class="col-md-3">
            <div class="<?php echo form_error('phone') ? 'form-group has-error' : 'form-group'; ?>">
                <label for="phone">Phone</label>
                <input class="form-control" name="phone" placeholder="Phone Number" value="<?php echo html_escape((string)($formValues['phone'] ?? '')); ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="<?php echo form_error('email') ? 'form-group has-error' : 'form-group'; ?>">
                <label for="email">Email</label>
                <input class="form-control" name="email" placeholder="Email Address" value="<?php echo html_escape((string)($formValues['email'] ?? '')); ?>">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="<?php echo form_error('year') ? 'form-group has-error' : 'form-group'; ?>">
                <label for="year">Term / Year <?php echo $section === 'former' ? '(e.g. 2018-2021)' : '(Optional)'; ?></label>
                <input type="text" class="form-control" name="year" id="year" list="section-year-suggestions"
                       placeholder="e.g. 2024-2025 or 2024"
                       value="<?php echo html_escape((string)($formValues['year'] ?? '')); ?>">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="section_position">
                    <?php echo $section === 'former' ? 'Order Position (Based on Year)' : 'Display Order'; ?>
                </label>
                <?php if ($section === 'former') {
                    $curPosVal = (isset($formValues['position']) && is_numeric($formValues['position']) && (int)$formValues['position'] > 0)
                        ? (int)$formValues['position']
                        : '';
                ?>
                    <input type="number" min="1" max="9999" class="form-control" name="position" id="section_position"
                           placeholder="e.g. 1, 2, 3... (1 shows first)"
                           value="<?php echo html_escape((string)$curPosVal); ?>">
                    <div style="font-size: 11px; color: #64748b; margin-top: 3px;">
                        Assign order based on year held (Presidents, Secretaries &amp; Treasurers sort together by this number).
                    </div>
                <?php } else {
                    $curPos = isset($formValues['position']) && is_numeric($formValues['position'])
                        ? (int)$formValues['position']
                        : (int)$defaultPosition;
                    $posLabels = [];
                    for ($p = 1; $p <= 25; $p++) {
                        $posLabels[$p] = (string)$p;
                    }
                    echo form_dropdown('position', $posLabels, $curPos, 'class="form-control has-default-select" id="section_position" style="width: 100%;"');
                } ?>
            </div>
        </div>
    </div>

    <?php if ($section === 'former') { ?>
        <datalist id="sec-former-desig-suggestions">
            <?php
            $roleOptionsForPrev = !empty($allDesignations) ? $allDesignations : ($designation ?? []);
            foreach ($roleOptionsForPrev as $dName) {
                if (!empty($dName) && strpos((string)$dName, '---') === false) {
                    echo '<option value="' . html_escape((string)$dName) . '">' . "\n";
                }
            }
            ?>
        </datalist>

        <!-- Multiple / Additional Positions Held Section -->
        <div class="form-group" style="margin-top: 10px; margin-bottom: 18px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                <div>
                    <label style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0;">
                        <i class="fa fa-history text-primary" style="margin-right: 4px;"></i> Additional / Other Positions Held
                    </label>
                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                        Click "+ Add Position" to add multiple roles &amp; terms for this leader (e.g. Secretary in 2016-18 and President in 2021-22).
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-primary" id="btn_sec_add_prev_pos" style="font-weight: 600; padding: 6px 12px; white-space: nowrap;">
                    <i class="fa fa-plus"></i> Add Position
                </button>
            </div>

            <div id="sec_previous_positions_list"></div>
            <div id="sec_no_prev_positions_msg" style="text-align: center; padding: 10px; color: #94a3b8; font-size: 12px; font-style: italic;">
                No extra positions added yet. Click "+ Add Position" above to record another term.
            </div>
        </div>
    <?php } ?>

    <datalist id="section-year-suggestions">
        <?php
        $cy = (int)date('Y');
        for ($i = $cy + 1; $i >= 1960; $i--) {
            $yr2 = $i . '-' . ($i + 1);
            echo "<option value=\"{$yr2}\">{$yr2}</option>\n";
        }
        for ($i = $cy + 1; $i >= 1960; $i--) {
            echo "<option value=\"{$i}\">{$i}</option>\n";
        }
        ?>
    </datalist>

    <div class="form-group">
        <label for="photo">Upload Photo</label>
        <div style="margin-bottom: 12px;">
            <div class="btn btn-primary btn-file" tabindex="500">
                <i class="glyphicon glyphicon-folder-open"></i>&nbsp; <span class="hidden-xs">Browse …</span>
                <input type="file" data-show-preview="true" class="file" name="image">
            </div>
            <button class="btn btn-default fileinput-remove-button" onclick="document.querySelector('#modal input[name=image]').value=''; return false;" title="Clear selected file" type="button">
                <i class="glyphicon glyphicon-trash"></i> Remove
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="form-group">
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
                    <label style="margin:0;">Original Image</label>
                    <button type="button" id="btnSelectFullPhoto" class="btn btn-xs btn-default"><i class="fa fa-expand"></i> Select Full Photo</button>
                </div>
                <div class="thumbnail-div">
                    <img src="<?php echo !empty($formValues['image']) ? base_url(OFFICE_BEARER . '/' . $formValues['image']) . '?t=' . time() : ''; ?>" id="thumbnail" style="max-width:100%;max-height:260px;" alt="">
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group">
                <label style="display:block;">Thumbnail Preview</label>
                <div style="position:relative; overflow:hidden; width:173px; height:214px;" class="thumbnail_preview_loader">
                    <img style="position: relative; max-width: none !important;" id="thumbnail_preview" src="<?php echo !empty($formValues['image']) ? base_url(OFFICE_BEARER . '/' . $formValues['image']) . '?t=' . time() : ''; ?>" alt="">
                    <input type="hidden" id="x1">
                    <input type="hidden" id="y1">
                    <input type="hidden" id="x2">
                    <input type="hidden" id="y2">
                    <input type="hidden" id="w">
                    <input type="hidden" id="h">
                </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="content">Published</label>
        <?php $isPub = isset($formValues['is_publish']) ? (int)$formValues['is_publish'] : 1; ?>
        <div class="btn-group margin" data-toggle="buttons">
            <label class="btn btn-default <?php echo $isPub === 1 ? 'active' : ''; ?>" data-active-class="success">
                <input type="radio" name="is_publish" value="1" autocomplete="off" <?php echo $isPub === 1 ? 'checked' : ''; ?>> Yes
            </label>
            <label class="btn btn-default <?php echo $isPub === 0 ? 'active' : ''; ?>" data-active-class="danger">
                <input type="radio" name="is_publish" value="0" autocomplete="off" <?php echo $isPub === 0 ? 'checked' : ''; ?>> No
            </label>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times text-danger"></i> Close</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
</div>
<?php echo form_close(); ?>
<?php if ($section === 'former') {
    $existingSecPrevPos = [];
    if (!empty($formValues['previous_positions'])) {
        if (is_array($formValues['previous_positions'])) {
            $existingSecPrevPos = array_values($formValues['previous_positions']);
        } else if (is_string($formValues['previous_positions'])) {
            $decPrev = json_decode($formValues['previous_positions'], true);
            if (is_array($decPrev)) $existingSecPrevPos = array_values($decPrev);
        }
    }
?>
<script>
(function($) {
    var existingPositions = <?php echo json_encode($existingSecPrevPos); ?>;
    var secPosIndex = 0;

    function escSecHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function updateSecPosTitle($row) {
        var idx = parseInt($row.data('idx'), 10) + 1;
        var desig = ($row.find('.sec-pos-desig').val() || '').trim();
        var yr = ($row.find('.sec-pos-year').val() || '').trim();
        var ord = ($row.find('.sec-pos-order').val() || '').trim();
        var html = '<i class="fa fa-briefcase text-primary" style="margin-right:6px;"></i>';
        html += desig ? '<strong style="color:#0f172a;">' + escSecHtml(desig) + '</strong>' : '<span style="color:#64748b;">Position #' + idx + '</span>';
        if (yr) html += ' <span class="text-muted" style="font-size:12px;">(' + escSecHtml(yr) + ')</span>';
        if (ord) html += ' <span class="badge" style="background:#0f766e;color:#fff;font-size:10px;margin-left:6px;">Order #' + escSecHtml(ord) + '</span>';
        $row.find('.sec-pos-title').html(html);
    }

    window.renderSecPositionRow = function(posData, startExpanded) {
        $('#sec_no_prev_positions_msg').hide();
        var i = secPosIndex++;
        var d = posData || {};
        var desig = escSecHtml(d.designation || '');
        var year = escSecHtml(d.year || '');
        var orderVal = (d.position !== undefined && d.position !== null && d.position !== '') ? escSecHtml(d.position) : '';
        var isEnabled = (d.is_enabled === undefined || d.is_enabled === 1 || d.is_enabled === '1' || d.is_enabled === true) ? '1' : '0';
        var expanded = (startExpanded === true || (!d.designation && !d.year));

        var html = '<div class="sec-prev-pos-row panel panel-default" data-idx="' + i + '" style="margin-bottom:8px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;">' +
            '<div class="sec-pos-header panel-heading" style="padding:8px 12px;background:#f1f5f9;cursor:pointer;display:flex;justify-content:space-between;align-items:center;">' +
                '<div class="sec-pos-title" style="font-size:13px;"></div>' +
                '<button type="button" class="btn btn-xs btn-danger btn-sec-remove-pos" title="Remove position"><i class="fa fa-trash"></i></button>' +
            '</div>' +
            '<div class="sec-pos-body panel-body" style="padding:10px 12px;' + (expanded ? '' : 'display:none;') + '">' +
                '<input type="hidden" name="previous_positions[' + i + '][level]" value="State">' +
                '<input type="hidden" name="previous_positions[' + i + '][is_enabled]" value="' + isEnabled + '">' +
                '<div class="row">' +
                    '<div class="col-md-5">' +
                        '<div class="form-group" style="margin-bottom:6px;">' +
                            '<label style="font-size:12px;">Role / Designation</label>' +
                            '<input type="text" class="form-control input-sm sec-pos-desig" name="previous_positions[' + i + '][designation]" list="sec-former-desig-suggestions" placeholder="e.g. President, General Secretary" value="' + desig + '">' +
                        '</div>' +
                    '</div>' +
                    '<div class="col-md-4">' +
                        '<div class="form-group" style="margin-bottom:6px;">' +
                            '<label style="font-size:12px;">Term / Year</label>' +
                            '<input type="text" class="form-control input-sm sec-pos-year" name="previous_positions[' + i + '][year]" list="section-year-suggestions" placeholder="e.g. 2018-2021" value="' + year + '">' +
                        '</div>' +
                    '</div>' +
                    '<div class="col-md-3">' +
                        '<div class="form-group" style="margin-bottom:6px;">' +
                            '<label style="font-size:12px;">Order Position</label>' +
                            '<input type="number" min="1" max="9999" class="form-control input-sm sec-pos-order" name="previous_positions[' + i + '][position]" placeholder="e.g. 1" value="' + orderVal + '">' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';

        var $row = $(html);
        $('#sec_previous_positions_list').append($row);
        updateSecPosTitle($row);
        return $row;
    };

    window.resetSecPositions = function() {
        secPosIndex = 0;
        $('#sec_previous_positions_list').empty();
        $('#sec_no_prev_positions_msg').show();
    };

    $(function() {
        $('#sec_previous_positions_list').empty();
        if (Array.isArray(existingPositions) && existingPositions.length > 0) {
            existingPositions.forEach(function(item) {
                window.renderSecPositionRow(item, false);
            });
        } else {
            $('#sec_no_prev_positions_msg').show();
        }
    });

    $(document).off('click.secAddPos', '#btn_sec_add_prev_pos').on('click.secAddPos', '#btn_sec_add_prev_pos', function(e) {
        e.preventDefault();
        $('#sec_previous_positions_list .sec-pos-body').slideUp(150);
        var $row = window.renderSecPositionRow(null, true);
        setTimeout(function() { $row.find('.sec-pos-desig').focus(); }, 100);
    });

    $(document).off('click.secTogglePos', '#sec_previous_positions_list .sec-pos-header').on('click.secTogglePos', '#sec_previous_positions_list .sec-pos-header', function(e) {
        if ($(e.target).closest('.btn-sec-remove-pos').length) return;
        $(this).closest('.sec-prev-pos-row').find('.sec-pos-body').slideToggle(150);
    });

    $(document).off('click.secDelPos', '#sec_previous_positions_list .btn-sec-remove-pos').on('click.secDelPos', '#sec_previous_positions_list .btn-sec-remove-pos', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).closest('.sec-prev-pos-row').remove();
        if ($('#sec_previous_positions_list .sec-prev-pos-row').length === 0) {
            $('#sec_no_prev_positions_msg').show();
        }
    });

    $(document).off('input.secPosChange change.secPosChange', '#sec_previous_positions_list .sec-pos-desig, #sec_previous_positions_list .sec-pos-year, #sec_previous_positions_list .sec-pos-order')
        .on('input.secPosChange change.secPosChange', '#sec_previous_positions_list .sec-pos-desig, #sec_previous_positions_list .sec-pos-year, #sec_previous_positions_list .sec-pos-order', function() {
            updateSecPosTitle($(this).closest('.sec-prev-pos-row'));
        });
})(jQuery);
</script>
<?php } ?>
