<?php

class UserDAO {

    public function getUser() {
        return "Konte";
    }

}

$userDao = new UserDAO();

echo $userDao->getUser();

?>