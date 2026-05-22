<?php
/**
 * Plugin Name: VIRKA Kontaktformular
 * Description: Custom kontaktformular shortcode
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;

function virka_form_assets(){

wp_enqueue_style(
'virka-form-style',
plugin_dir_url(__FILE__) . 'css/style.css',
array(),
time()
);

wp_enqueue_script(
'virka-form-script',
plugin_dir_url(__FILE__) . 'js/script.js',
array(),
time(),
true
);

}

add_action('wp_enqueue_scripts', 'virka_form_assets');

function virka_kontaktformular_shortcode(){

ob_start();

if(isset($_POST['virka_submit'])){

$navn=sanitize_text_field($_POST['virka_navn']);
$mail=sanitize_email($_POST['virka_mail']);
$telefon=sanitize_text_field($_POST['virka_telefon']);
$besked=sanitize_textarea_field($_POST['virka_besked']);

$muligheder=isset($_POST['virka_muligheder'])
? implode(', ', $_POST['virka_muligheder'])
: 'Ingen valgt';

$to='ingibjorgm1997@gmail.com';

$subject='Ny kontaktformular';

$message="
Navn: $navn

Mail: $mail

Telefon: $telefon

Valgmuligheder:
$muligheder

Besked:
$besked
";

$headers=array(
'Reply-To: '.$navn.' <'.$mail.'>'
);

wp_mail($to, $subject, $message, $headers);

echo '<div class="virka-success">Tak! Din besked er sendt.</div>';

}

?>

<form class="virka-form" method="POST">

<label>Navn *</label>
<input type="text" name="virka_navn" required>

<label>Mail *</label>
<input type="email" name="virka_mail" required>

<label>Telefon nr *</label>
<input type="text" name="virka_telefon" required>

<label>Vælg muligheder</label>

<div class="virka-dropdown">

<button type="button" class="virka-dropdown-toggle">
∨
</button>

<div class="virka-dropdown-menu">

<label><input type="checkbox" name="virka_muligheder[]" value="Hjemmeside"> Hjemmeside</label>

<label><input type="checkbox" name="virka_muligheder[]" value="Branding"> Branding</label>

<label><input type="checkbox" name="virka_muligheder[]" value="Logo"> Logo</label>

<label><input type="checkbox" name="virka_muligheder[]" value="Grafisk design"> Grafisk design</label>

<label><input type="checkbox" name="virka_muligheder[]" value="Print"> Print</label>

<label><input type="checkbox" name="virka_muligheder[]" value="SoMe"> SoMe</label>

<label><input type="checkbox" name="virka_muligheder[]" value="Reklame film"> Reklame film</label>

<label><input type="checkbox" name="virka_muligheder[]" value="Andet"> Andet</label>

</div>

</div>

<label>Besked</label>

<textarea name="virka_besked" placeholder="Hej VIRKA

Jeg mangler hjælp til hjemmeside, logo og SoMe-content til min virksomhed.

Jeg vil gerne høre mere om, hvordan I kan hjælpe.

Mvh [Navn]"></textarea>

<button type="submit" name="virka_submit" class="virka-submit">
Send
</button>

</form>

<?php

return ob_get_clean();

}

add_shortcode('virka_kontaktformular', 'virka_kontaktformular_shortcode');