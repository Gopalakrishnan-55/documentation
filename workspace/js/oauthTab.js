/**
    * ### Problem Summary
       `home.php`ல்:

       1. **Nested tabs** மற்றும் main tabs அனைத்தும் ஒரே `#myTab` உள்ளே இருந்தது.
       2. Bootstrap tab plugin menu active state-ஐ சரியாக manage செய்யவில்லை.
       3. பழைய JavaScript `.active` menu class-ஐ மட்டும் remove செய்தது; content pane-ன் `.show active` class remove செய்யவில்லை.
       4. அதனால் `workspace/bootstrap` content-உடன் `changes` content-மும் தொடர்ந்து காட்டப்பட்டது.
       5. ஆரம்பத்தில் `changes.php`ல் missing `</div>` இருந்ததால் HTML structure-மும் தவறாக இருந்தது.

       இப்போது jQuery handler எல்லா பழைய tab panes-ஐ hide செய்து, click செய்த tab-ன் content மட்டும் காட்டுகிறது.
    */
/**
    * 
    * `click.oauthTabs` என்பது jQuery **event namespace**.

       `home.php`ல்:

       ```js
       .off('click.oauthTabs', ...)
       .on('click.oauthTabs', ...)
       ```

       இதில்:
       - `click` = click event
       - `oauthTabs` = இந்த click handler-க்கு கொடுத்த தனிப்பட்ட பெயர்

       இதன் பயன்:
       ```js
       .off('click.oauthTabs', ...)
       ```
       முன்பு attach செய்த OAuth tab handler-ஐ மட்டும் remove செய்கிறது.

       ```js
       .on('click.oauthTabs', ...)
       ```
       புதிய handler-ஐ attach செய்கிறது.
       இதனால் page மீண்டும் render ஆகும்போது அதே handler பலமுறை attach ஆகாது. மற்ற click events-க்கு எந்த பாதிப்பும் ஏற்படாது. `oauthTabs` என்ற பெயரை வேறு எந்த பெயராகவும் வைக்கலாம்; அது developer-defined namespace.
               */
$(document)

    .off('click.oauthTabs', '#myTab [data-bs-toggle="tab"]')
    .on('click.oauthTabs', '#myTab [data-bs-toggle="tab"]', function (event) {
        event.preventDefault();

        const $tab = $(this);
        const target = $tab.attr('data-bs-target');

        $('#myTab [data-bs-toggle="tab"]').removeClass('active');
        $('.tab-content > .tab-pane').removeClass('show active');

        $tab.addClass('active');
        $(target).addClass('show active');
    });

