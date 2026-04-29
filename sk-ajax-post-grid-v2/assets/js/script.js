jQuery(document).ready(function($){

    function loadPosts(page = 1, append = false){

        $.ajax({
            url: sk_ajax_obj.ajax_url,
            type: 'POST',

            data: {
                action: 'sk_load_posts',
                nonce: sk_ajax_obj.nonce,
                page: page,
                category: $('#sk-category-filter').val(),
                tag: $('#sk-tag-filter').val()
            },

            beforeSend: function(){
                $('#sk-load-more').text('Loading...');
            },

            success: function(response){

                if(append){

                    if($('#sk-post-grid .sk-grid').length){
                        $('#sk-post-grid .sk-grid').append($(response).find('.sk-post-item'));
                    }

                } else {

                    $('#sk-post-grid').html(response);
                }

                $('#sk-load-more').text('Load More');
            }
        });
    }

    $('#sk-category-filter, #sk-tag-filter').on('change', function(){

        $('#sk-load-more').attr('data-page', 1);

        loadPosts(1, false);
    });

    $('#sk-clear-filters').on('click', function(){

        $('#sk-category-filter').val('');
        $('#sk-tag-filter').val('');

        $('#sk-load-more').attr('data-page', 1);

        loadPosts(1, false);
    });

    $('#sk-load-more').on('click', function(){

        let page = parseInt($(this).attr('data-page'));

        page++;

        $(this).attr('data-page', page);

        loadPosts(page, true);
    });

});
