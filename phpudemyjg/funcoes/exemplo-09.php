<?php

 //  $hierarquia = array (
//         array(
//           'nome_cargo'=> 'CEO',
//           'subordinados'=> array (
//            //Inicio: Diretor Comercial
//             array(
//               'nome_cargo'=> 'Direto Comercial',
//               'subordinados' => array (
//                 // Inicio: Gerente de vendas
//                 array(
//                   'nome_cargo'=>'Gerente de Vendas'
//                 )
//                 // Termino: Gerente de vendas
//               )
//             ),
//             // Termino: Diretor Comercial
//             // Inicio: Diretor Financeiro
//             array(
//               'nome_cargo'=> 'Diretor Financeiro',
//               'subordinados'=> array (
//                 // Inicio: Gerente de contas a Pagar
//                 array (
//                   'nome_cargo'=> 'Gerente de Contas a Pagar',
//                   'subordinados'=> array(
//                     //Inicio: Supervisor de pagamentos
//                     array(
//                       'nome_cargo'=> 'Supervisor de Pagamentos'
//                     )
//                     //Termino: Supervisor de Pagamentos
//                   )
//                 )
//                     ),
//nao estava imprimindo a partir daqui // termino: Gerente de contas a pagar

// // Inicio: Gerente de compras
//               array(
//                  'nome_cargo'=>'Gerente de compras',
//                  'subordinados'=> array(
//                 // Inicio: Supervisor de suprimentos
//                   array(
//                     'nome_cargo'=>'Supervisor de Suprimentos',
//                     'subordinados' =>array(

//                       array (
//                         'nome_cargo' => 'Funcionario'
//                       )
//                     )
//                   )
//                   // Termino: Supervisor de suprimentos
//                  )
//                       )
// // Termino: Gerente de Compras
//             )
//             // Termino: Direto Financeiro
//           )
//         )

// );

$hierarquia = array(
    array(
        'nome_cargo' => 'CEO',
        'subordinados' => array(
            // Diretor Comercial
            array(
                'nome_cargo' => 'Diretor Comercial',
                'subordinados' => array(
                    // Gerente de Vendas
                    array(
                        'nome_cargo' => 'Gerente de Vendas'
                    )
                )
            ),
            // Diretor Financeiro
            array(
                'nome_cargo' => 'Diretor Financeiro',
                'subordinados' => array(
                    // Gerente de Contas a Pagar
                    array(
                        'nome_cargo' => 'Gerente de Contas a Pagar',
                        'subordinados' => array(
                            // Supervisor de Pagamentos
                            array(
                                'nome_cargo' => 'Supervisor de Pagamentos'
                            )
                        )
                    ),
                    // Gerente de Compras
                    array(
                        'nome_cargo' => 'Gerente de Compras',
                        'subordinados' => array(
                            // Supervisor de Suprimentos
                            array(
                                'nome_cargo' => 'Supervisor de Suprimentos',
                                'subordinados' => array(
                                    array(
                                        'nome_cargo' => 'Funcionario'
                                    )
                                )
                            )
                        )
                    )
                )
            )
        )
    )
);

function exibe($cargos){

  $html = '<ul>';

  foreach ($cargos as $cargo) {

           $html .= "<li>";

           $html .= $cargo ['nome_cargo'];

           if (isset($cargo['subordinados']) && count($cargo['subordinados']) > 0) {

            $html .= exibe($cargo['subordinados']);
           }

           $html .= "</li>";

  }

   $html .= '</ul>';


   return $html;

}

echo exibe($hierarquia);


?>