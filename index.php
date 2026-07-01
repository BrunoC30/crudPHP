<?php

$arquivo = "db.json";
$output = ". . . vazio . . .";


do{
echo "<<LISTA>>\n===---------------------------===\n";

if(file_exists($arquivo) && filesize($arquivo)>0){
    $conteudo = file_get_contents($arquivo);
    $jsonConvertido = json_decode($conteudo,true);
    $lista = $jsonConvertido;
    print_r($lista);
} else{
    echo $output;
    $lista = [];
}

echo "\n===---------------------------===";
echo "\n1- adicionar tarefa\n2- editar tarefa\n3- remover tarefa\n";
echo "input: ";
$resposta = trim(fgets(STDIN));

switch($resposta){
    case "1": //add
        echo "Tarefa: ";
        $input = trim(fgets(STDIN));
        $modelo = ["id" => uniqid(),"conteudo"=>$input];
        $lista[] = $modelo;//adicona ao final da lista
    break;
    
    case "2": //edita
        echo "id tarefa: ";
        $input = trim(fgets(STDIN));
        editar($input,$lista);
    break;

    case "3"://remove
        echo "id tarefa: ";
        $input = trim(fgets(STDIN));
        deletar($input,$lista);
    break;
}

$listaFormatada = json_encode($lista,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
file_put_contents($arquivo,$listaFormatada);

}while($resposta!=="0");

function deletar($id){
    global $lista;
    foreach($lista as $i=>$tarefa){
        if($tarefa["id"] == $id){
            echo "entrou!!";
           unset($lista[$i]);
        }
    }
}

function editar($id){
    global $lista;
    foreach($lista as $i=> $tarefa){
         if($tarefa["id"]==$id){
            echo "\n Renomar: ";
            $input = trim(fgets(STDIN));
            //$tarefa["conteudo"] = $input;
            $lista[$i]["conteudo"] = $input;
        }
    }
}
?>