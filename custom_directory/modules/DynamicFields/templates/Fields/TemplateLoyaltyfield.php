<?php
use Symfony\Component\Validator\Constraints as AssertBasic;
use Sugarcrm\Sugarcrm\Security\InputValidation\Request;

require_once('modules/DynamicFields/templates/Fields/TemplateEnum.php');

class TemplateLoyaltyfield extends TemplateEnum
{
    function __construct()
    {
        parent::__construct();
        $this->vardef_map['ext2'] = 'colors';
        $this->vardef_map['icon_height'] = 'ext3';
        $this->vardef_map['ext3'] = 'icon_height';
        $this->vardef_map['icon_width'] = 'ext4';
        $this->vardef_map['ext4'] = 'icon_width';
        $this->vardef_map['icons'] = 'enum';
        $this->vardef_map['ext5'] = 'icons';

        $this->vardefMapValidation['enum'] = array(
            'Assert\All' => array(
                'constraints' => array(
                    'Assert\Type' => array(
                        'type' => 'string'
                    )
                )
            )
        );

    }

    function populateFromPost(Request $request = null)
    {
        parent::populateFromPost($request);
    }

    function get_field_def()
    {
        $def = parent::get_field_def();

        $def['dbType'] = 'varchar';

        return $def;
    }

    function save($df){
        $this->vardef_map['icon_height'] = $_POST['icon_height'];
        $this->vardef_map['ext3'] = $this->vardef_map['icon_height'];
        $this->vardef_map['icon_width'] = $_POST['icon_width'];
        $this->vardef_map['ext4'] = $this->vardef_map['icon_width'];
        $this->vardef_map['icons'] = json_encode($_POST['icons']);
        $this->vardef_map['ext5'] = $this->vardef_map['icons'];
        parent::save($df);
    }

}
