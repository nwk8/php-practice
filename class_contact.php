<?php
class Contact
{
  // Properties
  private string $name;
  private string $email;
  private string $phoneType;
  private string $phone;
  private string $contactType;

    public function __construct($name, $email, $areaCode, $phoneType, $phoneNumber, $extension, $contactType)
    {
        $this->name = $name;
        $this->email = $email;
    
        if ($areaCode != "" && $phoneNumber != "") {
            $this->phone = "(" . $areaCode . ") " . $phoneNumber;
    
            if ($extension != "") {
                $this->phone .= "," . $extension;
            }
        } else {
            $this->phone = "";
        }
        $this->phoneType = $phoneType;
        $this->contactType = implode(",", $contactType);
    }
  

  // Get Methods
  function get_name()
  {
    return $this->name;
  }
  function get_email()
  {
    return $this->email;
  }
  function get_phoneType()
  {
    return $this->phoneType;
  }
  function get_phone()
  {
    return $this->phone;
  }
  function get_contactType()
  {
    return $this->contactType;
  }
}