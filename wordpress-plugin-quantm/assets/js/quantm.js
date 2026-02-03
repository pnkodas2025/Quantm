(function($){
    function handleResponse(resp, target) {
        var data = resp || {};
        $(target).html(JSON.stringify(data, null, 2));
    }

    $(document).on('submit', '#quantm-login-form', function(e){
        e.preventDefault();
        var $form = $(this);
        var data = {
            email: $form.find('input[name="email"]').val(),
            password: $form.find('input[name="password"]').val()
        };
        $.ajax({
            url: quantmConfig.restRoot + '/proxy/auth/login',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
                'X-WP-Nonce': quantmConfig.nonce
            }
        }).done(function(resp){
            $('.quantm-login-result').css('color', 'green').text('Logged in successfully.');
            console.log('login success', resp);
        }).fail(function(xhr){
            var text = 'Login failed';
            if (xhr && xhr.responseText) {
                text = xhr.responseText;
            }
            $('.quantm-login-result').css('color', 'red').text(text);
        });
    });

    $(document).ready(function(){
        // load dashboard data
        $('.quantm-dashboard-content').each(function(){
            var $target = $(this);
            $.get(quantmConfig.restRoot + '/proxy/dashboard', function(resp){
                handleResponse(resp, $target);
            }).fail(function(){
                $target.text('Unable to load dashboard. Check plugin settings.');
            });
        });

        // latest trades
        $('.quantm-trades-list').each(function(){
            var $target = $(this);
            $.get(quantmConfig.restRoot + '/proxy/trades', function(resp){
                handleResponse(resp, $target);
            }).fail(function(){
                $target.text('Unable to load trades.');
            });
        });

        // rules
        $('.quantm-rules-list').each(function(){
            var $target = $(this);
            $.get(quantmConfig.restRoot + '/proxy/rules', function(resp){
                handleResponse(resp, $target);
            }).fail(function(){
                $target.text('Unable to load rules.');
            });
        });
    });

})(jQuery);
