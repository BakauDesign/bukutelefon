<?php
/**
 * Fungsi untuk merender komponen Input standar
 */
function renderInput($name, $label, $type = 'text', $value = '', $placeholder = '', $required = true) {
    $reqAttr = $required ? 'required' : '';
    // Hindari XSS attack saat menampilkan value dari user
    $safeValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    
    echo "
    <div class='mb-4'>
        <label for='$name' class='block text-gray-700 font-medium mb-2'>$label</label>
        <input type='$type' id='$name' name='$name' value='$safeValue' placeholder='$placeholder' $reqAttr
               class='w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500'>
    </div>
    ";
}

/**
 * Fungsi untuk merender komponen Button submit
 */
function renderButtonSubmit($label) {
    echo "
    <button type='submit' class='bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition w-full md:w-auto'>
        <i class='fas fa-save mr-2'></i> $label
    </button>
    ";
}
?>