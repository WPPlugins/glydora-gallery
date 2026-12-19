jQuery(document).ready(function ($) {
    const l10n = window.glydoraAdminL10n || {};
    let frame;

    // Helper: update hidden input and item count
    function syncMediaIds() {
        const ids = [];
        $('#glydora-sortable-media .glydora-admin-item').each(function () {
            const id = $(this).data('id');
            if (id) ids.push(id);
        });
        $('#glydora_media_ids').val(ids.join(','));
        $('#glydora-count').text(ids.length);
    }

    // Initialize Sortable for drag-and-drop
    if ($('#glydora-sortable-media').length && typeof $.fn.sortable !== 'undefined') {
        $('#glydora-sortable-media').sortable({
            placeholder: 'glydora-sortable-placeholder glydora-admin-item',
            items: '.glydora-admin-item',
            cursor: 'grabbing',
            opacity: 0.8,
            update: function () {
                syncMediaIds();
            }
        });
    }

    // ADD MEDIA (IMAGES / VIDEOS)
    $(document).on('click', '.glydora-add-media', function (e) {
        e.preventDefault();

        let existingIds = $('#glydora_media_ids').val();
        existingIds = existingIds ? existingIds.split(',').map(s => s.trim()) : [];

        frame = wp.media({
            title: l10n.mediaTitle || 'Select Gallery Images or Videos',
            multiple: true,
            library: { type: ['image', 'video'] }
        });

        frame.on('select', function () {
            const grid = $('#glydora-sortable-media');
            let ids = [...existingIds];

            frame.state().get('selection').each(function (att) {
                const id = att.id.toString();

                // Prevent duplicates
                if (ids.includes(id)) return;
                ids.push(id);

                const isVideo = att.attributes.type === 'video' || (att.attributes.mime && att.attributes.mime.indexOf('video') !== -1);
                const thumb = att.attributes.sizes?.thumbnail?.url || att.attributes.icon || '';

                const $item = $('<div />', { class: 'glydora-admin-item', 'data-id': id });
                const $preview = $('<div />', { class: 'glydora-item-preview' });
                $preview.append($('<img />', { src: thumb, alt: '' }));

                if (isVideo) {
                    const $videoTag = $('<span />', { class: 'glydora-video-tag' });
                    $videoTag.append($('<span />', { class: 'dashicons dashicons-video-alt3' }));
                    $videoTag.append(document.createTextNode(' ' + (l10n.videoLabel || 'Video')));
                    $preview.append($videoTag);
                }

                const $removeBtn = $('<button />', {
                    type: 'button',
                    class: 'glydora-remove',
                    title: l10n.removeItem || 'Remove Item',
                    html: '&times;'
                });

                $item.append($preview).append($removeBtn);
                grid.append($item);
            });

            syncMediaIds();
        });

        frame.open();
    });

    // REMOVE SINGLE ITEM
    $(document).on('click', '.glydora-remove', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        const item = $(this).closest('.glydora-admin-item');
        item.fadeOut(150, function () {
            item.remove();
            syncMediaIds();
        });
    });

    // Update controls visibility based on selected layout
    function updateSettingsVisibility(layoutType) {
        const isSlider = (layoutType === 'masonry_slider' || layoutType === 'uniform_slider');
        const isUniform = (layoutType === 'uniform_grid' || layoutType === 'uniform_slider');

        if (isSlider) {
            $('#glydora-slider-options').removeClass('glydora-is-hidden').slideDown(200);
            $('#glydora-rows-desc').text(l10n.rowsSlider || 'For Slider: sets items per slide page (Columns × Rows). E.g. 4 cols × 3 rows = 12 items.');
        } else {
            $('#glydora-slider-options').slideUp(200);
            $('#glydora-rows-desc').text(l10n.rowsGrid || 'For Grid: determines row alignment.');
        }

        if (isUniform) {
            $('#glydora-aspect-col, #glydora-fit-col').slideDown(200);
        } else {
            $('#glydora-aspect-col, #glydora-fit-col').slideUp(200);
        }
    }

    // Initialize layout settings visibility on load
    const initialLayout = $('input[name="glydora_layout_type"]:checked').val() || 'masonry';
    updateSettingsVisibility(initialLayout);

    // LAYOUT CARD SELECTOR (4 Distinct Layout Choices)
    $(document).on('click', '.glydora-layout-card', function () {
        $('.glydora-layout-card').removeClass('active');
        $(this).addClass('active');

        const radio = $(this).find('input[type="radio"]');
        radio.prop('checked', true);

        const val = radio.val();
        updateSettingsVisibility(val);

        // Keep Aspect Ratio dropdown in sync without auto-switching layout
        const aspectSelect = $('#glydora_aspect');
        if (aspectSelect.length) {
            if (val === 'masonry' || val === 'masonry_slider') {
                aspectSelect.val('auto');
            } else if (val === 'uniform_grid' || val === 'uniform_slider') {
                if (aspectSelect.val() === 'auto') {
                    aspectSelect.val('4/3');
                }
            }
        }
    });

    // COPY SHORTCODE & SLUG BUTTON
    $(document).on('click', '.glydora-copy-btn', function (e) {
        e.preventDefault();
        const btn = $(this);
        const shortcode = btn.data('shortcode') || btn.text().trim();

        if (!shortcode) return;

        const originalText = btn.text();

        function showCopied() {
            btn.text(l10n.copied || 'Copied!');
            if (btn.is('button')) {
                btn.addClass('button-primary');
            } else {
                btn.css({ 'background': '#bbf7d0', 'color': '#166534', 'border-color': '#86efac' });
            }
            setTimeout(function () {
                btn.text(originalText);
                if (btn.is('button')) {
                    btn.removeClass('button-primary');
                } else {
                    btn.removeAttr('style');
                }
            }, 1800);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(shortcode).then(showCopied).catch(fallbackCopy);
        } else {
            fallbackCopy();
        }

        function fallbackCopy() {
            const temp = $('<textarea>');
            $('body').append(temp);
            temp.val(shortcode).select();
            document.execCommand('copy');
            temp.remove();
            showCopied();
        }
    });

});
