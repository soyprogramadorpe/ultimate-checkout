jQuery(function($){

    var _slide_login = $('#slide-login');

    //Open Login
    $('#open-login-slide').click(function(e){
        e.preventDefault();
        if( _slide_login.is(':visible') ){
            _slide_login.slideUp('slow', function(){});
        }else{
            _slide_login.slideDown('slow', function(){});
        }
    });

    //Ajax validate Email
    $('.woocommerce-shipping-fields .woocommerce-form-login #username').change(function(){
        //reset
        _slide_login.slideUp('slow', function(){});
        $('.woocommerce-account-fields').css('display', 'block');

        var form_row = $(this).parents('.form-row.form-row-email');
        form_row.find('.error-validated').remove();
        var error = validated_field( form_row );

        if( error == 0 ){
            $.ajax({
                url: ajax_login_object.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    'action': 'wc_checkout_validate_email_login', //calls wp_ajax_nopriv_ajaxlogin
                    'email': $(this).val(),
                },
                beforeSend:function() {
                    form_row.find('.spinner').css('display', 'inline-block');
                    $('.go-step-2').attr('disabled','disabled');
                },
                success:function(response){
                    if(response.user_exists){
                        _slide_login.slideDown('slow', function(){});
                        $('.woocommerce-account-fields').css('display', 'none');
                    }
                    form_row.find('.spinner').css('display', 'none');
                    $('.go-step-2').removeAttr('disabled');
                }
            });
        }
        
    });

    //Ajax Login
    jQuery('.woocommerce-checkout .woocommerce-form-login button[name="login"]').on('click',function(e){
        e.preventDefault();
        var form_row = $(this).parents('.woocommerce-form-login').find('p.form-row-email');
        form_row.find('.error-validated').remove();
        var error = validated_field( form_row );

        if( error == 0 ){
            $.ajax({
                url: ajax_login_object.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    'action': 'wc_checkout_login', 
                    'email': $(this).parents('.woocommerce-form-login').find('#username').val(),
                    'password': $(this).parents('.woocommerce-form-login').find('#password').val(),
                },
                beforeSend:function() {
                    $('.message-login').html('');
                    $('.form-row-button .spinner').css('display', 'inline-block');
                },
                success:function(response){
                    if(response.loggedin){
                        location.reload();
                    }else{
                        $('.message-login').html('La contraseña es incorrecta. Vuelve a intentarlo');
                    }
                    $('.form-row-button .spinner').css('display', 'none');
                }
            });
        }
    });


    var update_billing = true;
    $('.woocommerce-shipping-fields .woocommerce-form-login #username').change(function(){
        $email = $(this).val();
        $('#billing_email').val($email).change();
        $('#billing_email').trigger('change');
    });
    $('#shipping_first_name').change(function(){
        if( update_billing ){ $('#billing_first_name').val( $(this).val() ); }
    });
    $('#shipping_last_name').change(function(){
        if( update_billing ){ $('#billing_last_name').val( $(this).val() ); }
    });
    $('#shipping_phone').change(function(){
        if( update_billing ){ $('#billing_phone').val( $(this).val() ); }
    });
    $('#billing_first_name, #billing_last_name').change(function(){
        update_billing = false;
    });
    /*****/

    // =========================================================================
    // DNI PERU AUTOCOMPLETE
    // =========================================================================
    if (typeof ajax_login_object !== 'undefined' && ajax_login_object.dni_enabled === '1') {

        // Helper: capitalizar texto "MARIA ISABEL" -> "Maria Isabel"
        function ucwords(str) {
            if (!str) return '';
            return str.toLowerCase().replace(/\b\w/g, function(c) { return c.toUpperCase(); });
        }

        // Bloquear solo números en campo DNI
        $(document).on('keypress', '#shipping_dni, #billing_dni', function(e) {
            if (e.which < 48 || e.which > 57) {
                e.preventDefault();
            }
        });

        // Lookup DNI en shipping
        var dniLookupTimer = null;
        $(document).on('input', '#shipping_dni', function() {
            var $input = $(this);
            var dni = $input.val().replace(/\D/g, '');
            $input.val(dni); // Limpiar no-numéricos

            clearTimeout(dniLookupTimer);

            if (dni.length === 8) {
                dniLookupTimer = setTimeout(function() {
                    performDniLookup(dni, 'shipping');
                }, 300);
            }
        });

        // Lookup DNI en billing
        var dniLookupTimerBilling = null;
        $(document).on('input', '#billing_dni', function() {
            var $input = $(this);
            var dni = $input.val().replace(/\D/g, '');
            $input.val(dni);

            clearTimeout(dniLookupTimerBilling);

            if (dni.length === 8) {
                dniLookupTimerBilling = setTimeout(function() {
                    performDniLookup(dni, 'billing');
                }, 300);
            }
        });

        function performDniLookup(dni, prefix) {
            var $field = $('#' + prefix + '_dni');
            var $wrapper = $field.closest('.form-row');

            // Mostrar spinner
            $wrapper.addClass('dni-loading');
            $wrapper.find('.dni-status').remove();

            $.ajax({
                url: ajax_login_object.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'ultimate_checkout_dni_lookup',
                    dni: dni
                },
                success: function(response) {
                    $wrapper.removeClass('dni-loading');

                    if (response.success && response.data) {
                        var data = response.data;

                        // Llenar nombres
                        $('#' + prefix + '_first_name').val(ucwords(data.nombres)).trigger('change');

                        // Llenar apellidos: paterno + materno
                        var apellidos = ucwords(data.apellido_paterno) + ' ' + ucwords(data.apellido_materno);
                        $('#' + prefix + '_last_name').val(apellidos.trim()).trigger('change');

                        // Llenar campos ocultos
                        $('#' + prefix + '_fecha_nacimiento').val(data.fecha_nacimiento || '');
                        $('#' + prefix + '_genero').val(data.genero || '');

                        // Indicador de éxito
                        $wrapper.append('<span class="dni-status dni-success">✓ DNI verificado</span>');

                        // Si es shipping y billing usa misma dirección, copiar a billing
                        if (prefix === 'shipping' && $('#billing_same_as_shipping_radio').is(':checked')) {
                            $('#billing_dni').val(dni);
                            $('#billing_first_name').val(ucwords(data.nombres)).trigger('change');
                            $('#billing_last_name').val(apellidos.trim()).trigger('change');
                            $('#billing_fecha_nacimiento').val(data.fecha_nacimiento || '');
                            $('#billing_genero').val(data.genero || '');
                        }
                    } else {
                        var msg = (response.data && response.data.message) ? response.data.message : 'DNI no encontrado';
                        $wrapper.append('<span class="dni-status dni-error">' + msg + '</span>');
                    }
                },
                error: function() {
                    $wrapper.removeClass('dni-loading');
                    $wrapper.append('<span class="dni-status dni-error">Error de conexión</span>');
                }
            });
        }
    }
    // =========================================================================

    //Change Shipping country - Update Billing Country
    $('#shipping_country').change(function(){
        $value = $(this).val();
        setTimeout(function() { 
            $('#billing_country').val($value);
            $('#billing_country').trigger('change');
        }, 500);
    });


    //Change Ship - Local Pickup
    //$('ul#shipping_method li:first-child input').trigger('click');
    $('#delivery-ship').on('change', function(){
        if( !$('#content-shipping-address').is(':visible') ){
            $('#content-shipping-address').slideDown('slow');
        }
        $('.go-step-2').html('Continuar');
        $('ul#shipping_method li:first-child input').trigger('click');
    });
    $('#delivery-pickup').on('change', function(){
        if( $('#content-shipping-address').is(':visible') ){
            $('#content-shipping-address').slideUp('slow');
        }
        $('.go-step-2').html('Continuar');
        $('#shipping_method_0_local_pickup10').trigger('click'); //ID Local Pickup : 10
    });

    //Steps
    $('.go-step-2').click(function(){
        var count_error = 0;
        //$('.validate_continue').css('display', 'none');

        //Validate Login
        $('.message-login').html('');
        if( $('.woocommerce-checkout .form-row-passowrd').is(':visible') ){
            count_error++;
        }
        if( $('.woocommerce-checkout .form-row-button').is(':visible') ){
            count_error++;
        }
        if( count_error > 0 ){
            $('.message-login').html('Por favor inicie sesión');
        }

        if( $('#delivery-pickup').is(':checked') ){
            var wrapper_email = $('.woocommerce-shipping-fields .form-row.form-row-email.validate-required'); //Email
            wrapper_email.removeClass('woocommerce-invalid');
            wrapper_email.removeClass('woocommerce-validated');
            wrapper_email.find('.error-validated').remove();
            count_error += validated_field( wrapper_email );
        }else{
            /** Shipping Fields **/
            var wrapper = $('.woocommerce-shipping-fields .form-row.validate-required');
            wrapper.removeClass('woocommerce-invalid');
            wrapper.removeClass('woocommerce-validated');

            wrapper.each(function(){
                var row_wrapper = $(this); //.form-row
                row_wrapper.find('.error-validated').remove();

                count_error += validated_field( row_wrapper );
            });
        }

        if( count_error == 0 ){ //Go to Step 2

            $name = $('#shipping_first_name').val();
            $lastname = $('#shipping_last_name').val();
            $address1 = $('#shipping_address_1').val();
            $address2 = $('#shipping_address_2').val();

            $city = $('#shipping_city').val();
            $state = $('#shipping_state').val();
            $zip = $('#shipping_postcode').val();
            $email = $('.woocommerce-form-login #username').val();
            $phone = $('#shipping_phone').val();

            if( $('#user_email_logged').length ){
                $('.info-contact .col-contact').html($('#user_email_logged').val());
                $('.info-contact .change-contact').css('display', 'none');
            }else{
                $('.info-contact .col-contact').html($('#username').val());
            }
            
            if( $address2 ){
                $address2 = ', ' + $address2;
            }
            $('.info-contact .col-ship-to').html( $name + ' ' + $lastname + ', ' + $address1 + ', ' + $city + ', ' + $state );

            if( $('#delivery-pickup').is(':checked') ){
                //Go to Payment
                $('.step-1').css('display', 'none');
                $('.step-2').css('display', 'none');
                $('.step-3').css('display', 'block');

                //Info
                $('.info-step .row-ship-to').css('display', 'none');
                $('.info-step .row-method .col-method').html('Recojo en Local');

                $('a.return-step-1-2').html('Volver atrás');

                $('.radio-group .radio-shipping').css('display', 'none');
                $('.radio-group .radio-billing .radio-title-wrap').css('display', 'none');
                $('.radio-group .radio-billing #billing-fields-container').css('display', 'block');
                $('ul.radio-group.rg-billing').addClass('only-billing');

            }else{ //Go to Shipping
                $('.step-1').css('display', 'none');
                $('.step-2').css('display', 'block');
                $('.step-3').css('display', 'none');

                //Info
                $('.info-step .row-ship-to').css('display', 'flex');

                $('a.return-step-1-2').html('Volver atrás');

                $('.radio-group .radio-shipping').css('display', 'block');
                $('.radio-group .radio-billing .radio-title-wrap').css('display', 'block');
                $('ul.radio-group.rg-billing').removeClass('only-billing');
                //$('.radio-group .radio-billing #billing-fields-container').css('display', 'none');
            }

            if( !$('#shipping_dif_from_billing_radio').is(':checked') ){
                $('#billing_first_name').val($name);
                $('#billing_last_name').val($lastname);
                $('#billing_address_1').val($address1);
                $('#billing_address_2').val($address2);
                $('#billing_city').val($city);
                $('#billing_postcode').val($zip);
                $('#billing_email').val($email);
                $('#billing_phone').val($phone);

                // Copiar Departamento (select)
                $state = $('#shipping_state').val();
                $('#billing_state').val($state).trigger('change');

                // Copiar País (select)
                $country = $('#shipping_country').val();
                $('#billing_country').val($country).trigger('change');

                // Copiar Distrito (campo de texto personalizado)
                var $district = $('#shipping_district').val();
                $('#billing_district').val($district).trigger('change');

                // Copiar DNI y campos ocultos
                if ($('#shipping_dni').length) {
                    $('#billing_dni').val($('#shipping_dni').val());
                    $('#billing_fecha_nacimiento').val($('#shipping_fecha_nacimiento').val());
                    $('#billing_genero').val($('#shipping_genero').val());
                }
            }
            

            $('html, body').animate({
                scrollTop: $("form.checkout").offset().top
            }, 500);
        }else{
            $('.validate_continue').css('display', 'block');
            $('.validate_continue').css('color', '#e2401c');
        }
        
    });


    $('#billing_same_as_shipping_radio').click(function(){
        $name = $('#shipping_first_name').val();
        $lastname = $('#shipping_last_name').val();
        $address1 = $('#shipping_address_1').val();
        $address2 = $('#shipping_address_2').val();

        $city = $('#shipping_city').val();
        $state = $('#shipping_state').val();
        $zip = $('#shipping_postcode').val();
        $email = $('.woocommerce-form-login #username').val();
        $phone = $('#shipping_phone').val();

        $('#billing_first_name').val($name);
        $('#billing_last_name').val($lastname);
        $('#billing_address_1').val($address1);
        $('#billing_address_2').val($address2);
        $('#billing_city').val($city);
        $('#billing_postcode').val($zip);
        $('#billing_phone').val($phone);

        // Copiar Departamento (select)
        $state = $('#shipping_state').val();
        $('#billing_state').val($state).trigger('change');

        // Copiar País (select)
        $country = $('#shipping_country').val();
        $('#billing_country').val($country).trigger('change');

        // Copiar Distrito (campo de texto personalizado)
        var $district = $('#shipping_district').val();
        $('#billing_district').val($district).trigger('change');

        // Copiar DNI y campos ocultos
        if ($('#shipping_dni').length) {
            $('#billing_dni').val($('#shipping_dni').val());
            $('#billing_fecha_nacimiento').val($('#shipping_fecha_nacimiento').val());
            $('#billing_genero').val($('#shipping_genero').val());
        }
    });


    $('.go-step-1, .info-contact a.change-contact, .info-contact a.change-ship').click(function(e){
        e.preventDefault();
        $('.step-2').css('display', 'none');
        $('.step-3').css('display', 'none');
        $('.step-1').css('display', 'block');
        $('html, body').animate({
            scrollTop: $("form.checkout").offset().top
        }, 500);
    });

    $('.info-contact a.change-method').click(function(e){
        if( $('#delivery-pickup').is(':checked') ){
            e.preventDefault();
            $('.step-2').css('display', 'none');
            $('.step-3').css('display', 'none');
            $('.step-1').css('display', 'block');
        }else{
            e.preventDefault();
            $('.step-2').css('display', 'block');
            $('.step-3').css('display', 'none');
            $('.step-1').css('display', 'none');
        }
        $('html, body').animate({
            scrollTop: $("form.checkout").offset().top
        }, 500);
    });

    $('.go-step-3').click(function(){
        $('.step-1').css('display', 'none');
        $('.step-2').css('display', 'none');
        $('.step-3').css('display', 'block');
        $('html, body').animate({
            scrollTop: $("form.checkout").offset().top
        }, 500);

        $name = $('#shipping_first_name').val();
        $lastname = $('#shipping_last_name').val();
        $address1 = $('#shipping_address_1').val();
        $address2 = $('#shipping_address_2').val();

        $city = $('#shipping_city').val();
        $state = $('#shipping_state').val();
        $zip = $('#shipping_postcode').val();
        $email = $('.woocommerce-form-login #username').val();

        $('.info-contact .col-contact').html($('#username').val());

        if( $address2 ){
            $address2 = ', ' + $address2;
        }
        $('.info-contact .col-ship-to').html( $name + ' ' + $lastname + ', ' + $address1 + ', ' + $city + ', ' + $state );
    
        $label_shipping = '';
        $('.cultura-depot-checkout-review-shipping-table #shipping_method li').each(function(){
            $id_checked = false;
            if( $(this).find('input').is(':checked') ){
                $id_checked = $(this).find('input').attr('id');
                $label_shipping = $('label[for="'+ $id_checked + '"]').html();
                console.log($('label[for="'+ $id_checked + '"]'));
                $('.info-contact .col-method').html( $label_shipping );
                return;
            }
        });
    });

    

    //Validate change field
    $('.woocommerce-shipping-fields .form-row.validate-required .input-text').change(function(){
        //console.log('aqui');
        var form_row = $(this).parents('.form-row');
        form_row.find('.error-validated').remove();
        validated_field( form_row );
    });

    //Validate field
    function validated_field( $row ){ 
        count_error = 0;
        if( $row.find('.input-text ') || $row.find('select') ){
            if( $row.find('.input-text').val() == '' || $row.find('select').val() == '' ) {
                $row.addClass('woocommerce-invalid'); // error
                $row.append( "<span class='error-validated'>Este campo es requerido.</span>" );
                count_error++;
            } else if( $row.hasClass('validate-email') && $row.find('.input-text').val() != '' ){
                if( !isEmail( $row.find('.input-text').val() ) ){
                    $row.addClass('woocommerce-invalid'); // error
                    $row.append( "<span class='error-validated'>Este valor debe ser un correo electrónico válido</span>" );
                    count_error++;
                }
                const email = $row.find('.input-text').val();
                const invalidDomains = ['teambading.com'];
                const emailDomain = email.substring(email.lastIndexOf("@") + 1);
                if (invalidDomains.some(domain => emailDomain.endsWith(domain))) {
                    $row.addClass('woocommerce-invalid'); // error
                    $row.append( "<span class='error-validated'>Este dominio no está permitido</span>" );
                    count_error++;
                } 

            } else if( $row.find('#shipping_phone').length ){
                $str_phone = $row.find('#shipping_phone').val();
                if( !$str_phone || $str_phone == '' || $str_phone == '() -' ){
                    $row.addClass('woocommerce-invalid'); // error
                    $row.append( "<span class='error-validated'>Este campo es requerido.</span>" );
                    count_error++;
                }
            }
            else {
                $row.addClass('woocommerce-validated'); // success
            }
        }
        return count_error;
    }

    function isEmail(email) {
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        return regex.test(email);
    }

    /** Mobile Checkout **/
    $('.order_review_mobile a#or_expand').click(function(){
        $parent = $(this).parents('.order_review_mobile');
        $parent.removeClass('active');
        if( $('#order_review').is(':visible') ){
            $('#order_review').slideUp('slow', function(){
                $parent.removeClass('active');
            });
        }else{
            $('#order_review').slideDown('slow', function(){
                $parent.addClass('active');
            });
        }
    });

    // AJAX Coupon Application
    $(document).on('click', '#apply_coupon_btn', function(e) {
        e.preventDefault();
        var coupon_code = $('#coupon_code').val();
        if (!coupon_code) return;
        
        var $wrapper = $('.coupon_checkout');
        $wrapper.css('opacity', '0.5');
        
        if (typeof wc_checkout_params === 'undefined') {
            $wrapper.css('opacity', '1');
            return;
        }

        $.ajax({
            type: 'POST',
            url: wc_checkout_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'apply_coupon' ),
            data: {
                security: wc_checkout_params.apply_coupon_nonce,
                coupon_code: coupon_code
            },
            success: function( code ) {
                $('.woocommerce-error, .woocommerce-message').remove();
                $wrapper.css('opacity', '1');
                if ( code ) {
                    $('form.checkout').before( code );
                    $(document.body).trigger('update_checkout', { update_shipping_method: false });
                }
            },
            error: function() {
                $wrapper.css('opacity', '1');
            }
        });
    });
});
