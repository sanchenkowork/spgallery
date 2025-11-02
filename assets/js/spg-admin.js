jQuery(document).ready(function($) {
    let frame;

    console.log('SPG Gallery script loaded');

    // Tabs
    $('.spg-tab-button').on('click', function() {
        const tabId = $(this).data('tab');
        $('.spg-tab-button, .spg-tab-content').removeClass('active');
        $(this).addClass('active');
        $('#' + tabId + '-tab').addClass('active');
    });

    // Open media frame
    $('#spg_add_images').on('click', function(e) {
        e.preventDefault();
        console.log('Add images button clicked');

        if (frame) {
            frame.open();
            return;
        }

        const currentIds = ($('#spg_gallery_input').val() || '')
            .split(',')
            .map(id => parseInt(id.trim()))
            .filter(id => !isNaN(id) && id > 0);

        console.log('Current IDs:', currentIds);

        frame = wp.media({
            title: 'Select project images',
            multiple: true
        });

        frame.on('open', () => {
            const selection = frame.state().get('selection');
            selection.reset();

            currentIds.forEach(id => {
                const attachment = wp.media.attachment(id);
                attachment.fetch().then(() => selection.add(attachment));
            });
        });

        frame.on('select', () => {
            const selection = frame.state().get('selection');
            const newIds = [];
            const container = $('#spg-gallery-container');

            console.log('Selected items:', selection.length);
            container.empty();

            selection.each(attachment => {
                const id = attachment.id;
                newIds.push(id);

                const thumbUrl = attachment.attributes?.sizes?.thumbnail?.url || attachment.attributes.url;
                console.log('Adding image:', id, thumbUrl);

                if (thumbUrl) {
                    container.append(`
                        <div class="spg-thumb" data-id="${id}">
                            <img src="${thumbUrl}" alt="">
                        </div>
                    `);
                }
            });

            $('#spg_gallery_input').val(newIds.join(','));
            updateGalleryUI(newIds.length);
        });

        frame.open();
    });

    // Clear gallery
    $('#spg_clear_images').on('click', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to clear the entire gallery?')) {
            $('#spg-gallery-container').empty();
            $('#spg_gallery_input').val('');
            $('#spg_add_images').text('Add Images');
            $('.spg-image-count').remove();
        }
    });

    // Update gallery UI
    function updateGalleryUI(count) {
        $('#spg_add_images').text('Edit Gallery');
        $('.spg-image-count').remove();
        $('.spg-gallery-buttons').append(`
            <span class="spg-image-count" style="margin-left:10px;color:#666;">
                ${count} images
            </span>
        `);
    }
});
