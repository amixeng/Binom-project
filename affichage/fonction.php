<?php
function dbconnect(){

    static $connect = null;

    if($connect === null){
        $connect = mysqli_connect('localhost','root','','employees');
        if(!$connect){
            die('Erreurd e connexion a la base de donnees : ' . mysqli_connect_error());
        }
        mysqli_set_charset($connect, 'utf8mb4');    
    }

return $connect;
}

function get_depatements(){
    
    $sql = "select * from departments";
    $requete = mysqli_query(dbconnect(),$sql);
    $resultat = array();

    while($ligne = mysqli_fetch_assoc($requete)){
        $resultat[] = $ligne; 
    }

    mysqli_free_result($requete);
    return $resultat;
}

function get_depatements_manager(){
    //PREMIER JOINTURE BRO
    $dep_join1 = "departments.dept_no";
    $dep_join2 = "dept_manager.dept_no";
    //DEUXIEME JOINTURE BRO
    $employee_join1 = "dept_manager.emp_no";
    $employee_join2 = "employees.emp_no";  
    $sql = "select * from departments join dept_manager join employees on %s = %s and %s = %s";
    $sql = sprintf($sql,$dep_join1,$dep_join2,$employee_join1, $employee_join2);
    $requete = mysqli_query(dbconnect(),$sql);
    $resultat = array();

    while($ligne = mysqli_fetch_assoc($requete)){
        $resultat[] = $ligne; 
    }
    
    mysqli_free_result($requete);
    return $resultat;
}


function get_par_depatements($num){
    $sql = "select * from dept_emp join employees on dept_emp.emp_no = employees.emp_no where dept_no = '%s'";
    $sql = sprintf($sql,$num);
    $requete = mysqli_query(dbconnect(),$sql);
    $resultat = array();
    
    while($ligne = mysqli_fetch_assoc($requete)){
        $resultat[] = $ligne; 
    }
    
    mysqli_free_result($requete);
    return $resultat;
    
}
//mbola ts ampy fonction tyh 
