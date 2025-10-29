<?php


// 1.1(1.2,1.3,1.4) Ripetere l’esercizio del controllo password visto a lezione (da soli o rivedendo il video) ;
// 2.Implementare un metodo che faccia reinserire la password qualora anche una delle regole non fosse rispettate e che, invece,2.1 lo interrompa in caso di password accettata;2.2 visualizzare in console quale regola non è stata rispettata  ;

// $password = readline("insercisci la psw:  ");

// echo $password;

// 1.1 almeno 8 caratteri 
function checkLength($string){
  if(strlen($string)>=8) {
    return true;
  }
  echo "la psw deve contenere almeno 8 caratteri \n";
  return false;
}

// $length= checkLength($password);
// var_dump($firstRule);

// 1.2.lettera maiuscola 

function checkUpper($string){
  for ($i=0; $i < strlen($string); $i++){ 
    if(ctype_upper($string[$i])){
      return true;
    }
  }
  echo "MAnca una lettera maiuscola \n";
  return false;
  
}
// $upper = checkUpper($password);
// var_dump($upper);

// 1.3.un unumero 

function checkNumber($string){
  for ($i=0; $i < strlen($string) ; $i++) { 
    if (is_numeric($string[$i])) {
      return true;
    }
  }
  echo "Almeno un carattere numerico \n";
  return false;
}

// $number = checkNumber($password);
// var_dump($number);

// 1.4. carattere speciale 

function checkSpecial($string){
  $specialChars = ['!', '@', '?', '#', '$', '&'];
  for ($i=0; $i < strlen($string) ; $i++) { 
    if (in_array($string[$i], $specialChars)){
      return true;
    }
  }
  echo "Almeno un carattere speciale \n";
  return false;
}

// $special = checkSpecial($password);
// var_dump($special);

// controlli password 
function checkPassword($string){
  
  $length = checkLength($string);
  $upper = checkUpper($string);
  $number = checkNumber($string);
  $special = checkSpecial($string);
  
  if($length && $upper && $number && $special){
    echo " Password accettata \n";
  }
  return $length && $upper && $number && $special;
}
// var_dump(checkPassword($password));

// 2.(2.1,2.2) check regole rispetatte

do {
   $password = readline( "insercisci la psw: \n");
} while (!checkPassword($password));