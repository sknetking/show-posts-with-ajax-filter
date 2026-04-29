jQuery(document).ready(function($){

    $(document).on('click', '.skpl-like-button', function(){

        let button = $(this);
        let post_id = button.data('post-id');

        if(!skpl_obj.logged_in){

            showToast('Login to like this post');

            return;
        }

        $.ajax({

            url: skpl_obj.ajax_url,
            type: 'POST',

            data: {
                action: 'skpl_toggle_like',
                nonce: skpl_obj.nonce,
                post_id: post_id
            },

            success: function(response){

                if(response.status === 'success'){

                    if(response.liked){

                        button.addClass('liked');

                    } else {

                        button.removeClass('liked');
                    }

                    button.siblings('.skpl-like-count').text(response.count + ' Likes');
                }
            }

        });

    });


    function showToast(message){

        $('.skpl-toast').text(message).fadeIn();

        setTimeout(function(){

            $('.skpl-toast').fadeOut();

        }, 2000);
    }

});
