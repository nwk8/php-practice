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
        $areaCode,
        $phoneNumber,
        $extension,
        $contactType
    ) {

        $this->name = $name;
        $this->email = $email;

        // Only build a phone number if both parts exist.

        if (!empty($areaCode) && !empty($phoneNumber)) {
            $this->phone = "(" . $areaCode . ") " . $phoneNumber;

            if (!empty($extension)) {

                $this->phone .= "," . $extension;

            }
        } else {
            $this->phone = "";
        }
        $this->contactType = implode(", ", $contactType);

    }
}