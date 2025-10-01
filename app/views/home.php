<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <script src="https://code.jquery.com/jquery-3.7.1.js"
            integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <style>

        .my_form {
            display: flex;
        }

        .group {
            margin: 50px;
        }
    </style>
</head>
<body>



<?php
$settings = json_decode($_COOKIE['password_settings'] ?? 'null', true);
?>
<form class="my_form" id="my_form" action="/form/submit" method="post">

    <div class="group">
        <label for="length">Length:</label>
        <input id="length" name="length" type="range" min="8" max="64" value="<?= isset($settings['length']) ? htmlspecialchars($settings['length']) : 8 ?>">
    </div>

    <div class="group">
        <label for="big_letters">Big letters:</label>
        <input id="big_letters" name="big_letters" type="checkbox" <?= !empty($settings['big_letters']) ? 'checked' : '' ?> >
    </div>

    <div class="group">
        <label for="numbers">Numbers:</label>
        <input id="numbers" name="numbers" type="checkbox" <?= !empty($settings['numbers']) ? 'checked' : '' ?> >
    </div>

    <div class="group">
        <label for="special_characters">Special characters:</label>
        <input id="special_characters" name="special_characters" type="checkbox" <?= !empty($settings['special_characters']) ? 'checked' : '' ?> >
    </div>

    <button type="submit">generate</button>

</form>

<div id="result" style="display: none">
    <h3 id="res"></h3>
    <button id="copy">copy</button>
    <h3 id="entropy"></h3>
</div>


<script>

    $(function () {
        $('#my_form').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: '/form/submit',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (resp) {
                    $('#result').show()
                    $('#res').text('');

                    $('#res').text(resp.password);
                    $('#entropy').text('Entrorpy:  ' + resp.entropy);
                },
                error: function (xhr) {

                    $('#result').text('Error: ' + xhr.status);
                }
            });
        });
    });

    $('#copy').on('click', function () {
        let text = $('#res').text();
        navigator.clipboard.writeText(text).then(function() {
            alert('Copied');
        }).catch(function(err) {
            console.error('Wrong copy: ', err);
            let temp = $('<textarea>');
            $('body').append(temp);
            temp.val(text).select();
            document.execCommand('copy');
            temp.remove();
            alert('Copied (fallback)');
        });
    });

</script>
</body>
</html>