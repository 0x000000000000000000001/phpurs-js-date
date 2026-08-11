<?php
$ffi_var = ["a" => 1];
function get_ffi() {
    global $ffi_var;
    return $ffi_var;
}
var_dump(get_ffi());
