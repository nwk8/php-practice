
<?php
class Contact
{
    public $name;
    public $email;
    public $phone;
    public $contactType;

    public function __construct(
        $name,
        $email,
        $phoneType,
        $areaCode,
        $phone,
        $ext,
        $contactType
    ) {
        $this->name = $name;
        $this->email = $email;

        if ($areaCode !== '' && $phone !== '') {
            $this->phone = "({$areaCode}) {$phone}";

            if ($ext !== '') {
                $this->phone .= ",{$ext}";
            }
        } else {
            $this->phone = '';
        }

        $this->contactType = implode(', ', $contactType);
    }
}
