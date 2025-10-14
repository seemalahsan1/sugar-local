<?php
class CustomModuleBuilderController extends ModuleBuilderController
{
    public function action_upload_file()
    {
        $name = end(explode('\\', $_POST["name"]));

        SugarAutoLoader::ensureDir('custom/uploads/icons');

        $data = substr($_POST['data'], strpos($_POST['data'], 'base64') + 7);
        $data = base64_decode($data);

        $image = imagecreatefromstring($data);
        imagealphablending( $image, false );
        imagesavealpha( $image, true );
        imagepng($image, 'custom/uploads/icons/' . $name . '.png', 9);
        imagedestroy($image);

        return $name;
    }
}
