<?php

/**
 * @var yii\web\View        $this
 */

use yii\bootstrap5\Html;

$this->title = 'Url shortener';
?>
    <div class="site-index">

        <div class="jumbotron text-center bg-transparent mt-5 mb-5">
            <div class="row">
                <div class="col-2"></div>
                <div class='col-8'>
                    <?= Html::label('Enter url','url') ?>
                    <div class="row">
                        <div class="col-10">
                            <div class="form-group">
                                <?= Html::textInput('original_url', '', ['id' => 'url', 'class' => 'form-control']) ?>
                                <div id="error" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-2">
                            <?= Html::submitButton('Submit', ['class' => 'btn btn-primary', 'id' => 'btn']) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div id="result"></div>
        </div>
    </div>
<?php
$this->registerCss(<<<CSS
#result{
    p {
        color: #0b5ed7;
        font-size: 1.2rem;
        font-weight: bold;
        cursor: pointer;
    }
}
CSS);
$this->registerJs(
    <<<JS
const error = document.getElementById('error');
const url = document.getElementById('url');
const result = document.getElementById('result');
url.addEventListener('input', (e) => {
    error.innerText = '';
    url.classList.remove('is-invalid');
})
result.addEventListener('click', (e) => {
    if (e.target.dataset.url !== undefined) {
        navigator.clipboard.writeText(e.target.innerText);
        alert('Урл скопирован')
    }
})

$('#btn').on('click', function(e) {
    e.preventDefault();
    $('#result').html('');
    $.ajax({
        url: '/url/generate',
        method: 'POST',
        data: { original_url: url.value },
        success: function(response) {
            if (response.error) {
                error.innerText = response.error;
                url.classList.add('is-invalid');
            } else {
                $('#result').html(
                    '<img src="data:image/png;base64,' + response.qr + '">' +
                    '<p data-url >' + response.short_url + '</p>'
                );
            }
        }
    });
});

JS
);?>