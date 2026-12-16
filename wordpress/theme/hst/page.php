<?php hst_consts();
$id = get_queried_object_id();
include hst_is_ec_page($id) ? get_template_directory() . '/pages/_shell.php' : hst_page_file(get_page_uri($id));
