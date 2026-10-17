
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

        // Format the phone number
        if (!empty($areaCode) && !empty($phone)) {
            $this->phone = "({$areaCode}) {$phone}";

            if (!empty($ext)) {
                $this->phone .= ",{$ext}";
            }

            if (!empty($phoneType)) {
                $this->phone = $phoneType . ': ' . $this->phone;
            }
        } else {
            $this->phone = '';
        }

        // Store contact types as a comma-separated string
        if (is_array($contactType)) {
            $this->contactType = implode(', ', $contactType);
        } else {
            $this->contactType = $contactType;
        }
    }
}
