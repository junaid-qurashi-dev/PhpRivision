<?php

class UserAuth
{

    // Public function hmm kehi pr bhi kaise bhi access kr skte h 
    public function test($name)
    {
        echo "Hello my name is $name";
    }

    // Private funciton directly call nhi kr skte h sirf class k ander hi usko access kr skte h 
    private function login($name)
    {
        echo "$name logged in";
    }

    // Private function ko isi class k ander access kiya 
    public function access($name)
    {
        $this->login($name);
    }

    protected function StudentMarks()
    {
        echo "Student result is pendding ";
    }
}

class Principale extends UserAuth
{
    public function getResult()
    {
        $this->StudentMarks();
    }
}

$user = new UserAuth();
$principal = new Principale();


$user->test("Alexa"); // Public function 
echo "<br/>";
$user->access("Junaid"); // Private function 
echo "<br/>";
$principal->getResult(); // Protected method ko call kiya
