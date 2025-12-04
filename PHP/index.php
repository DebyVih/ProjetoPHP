<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ordem de Serviços</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 14px;
        }

        .titulo {
            background: #1b8f4c;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .campoLabel {
            width: 150px;
            font-weight: bold;
        }

        .assinaturas {
            margin-top: 50px;
            width: 100%;
            text-align: center;
            font-size: 14px;
        }

        .email {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Ordem de Serviços</h2>

<!-- ORDEM DE SERVIÇO -->
<table>
    <tr><th class="titulo" colspan="6">Ordem de serviço</th></tr>

    <tr>
        <td class="campoLabel">OS:</td>
        <td></td>

        <td class="campoLabel">Data:</td>
        <td></td>

        <td class="campoLabel">Situação:</td>
        <td>(Uso exclusivo dos técnicos)</td>
    </tr>

    <tr>
        <td class="campoLabel">Solicitante:</td>
        <td></td>

        <td class="campoLabel">Área:</td>
        <td colspan="3"></td>
    </tr>
</table>

<!-- DADOS CLIENTE -->
<table>
    <tr><th class="titulo" colspan="6">Dados do cliente</th></tr>

    <tr>
        <td class="campoLabel">Nome</td>
        <td colspan="5"></td>
    </tr>

    <tr>
        <td class="campoLabel">Telefone</td>
        <td colspan="5"></td>
    </tr>

    <tr>
        <td class="campoLabel">Endereço</td>
        <td colspan="5"></td>
    </tr>

    <tr>
        <td class="campoLabel">Bairro</td>
        <td></td>

        <td class="campoLabel">Cidade</td>
        <td></td>

        <td class="campoLabel">UF</td>
        <td></td>

        <td class="campoLabel">CEP</td>
        <td></td>
    </tr>
</table>

<!-- EQUIPAMENTO -->
<table>
    <tr><th class="titulo" colspan="6">Equipamento</th></tr>

    <tr>
        <td class="campoLabel">Local/Equipamentos:</td>
        <td colspan="5">(Descrever o local e o equipamento com problema)</td>
    </tr>

    <tr>
        <td class="campoLabel">Justificativa:</td>
        <td colspan="5">(Justificar o porquê deverá ser realizado o serviço)</td>
    </tr>

    <tr>
        <td class="campoLabel">Defeito/Problema/Manutenção:</td>
        <td colspan="5">
            (Descrever o defeito apresentado ou problema.  
            Instalação de softwares e equipamentos: tipo de software, licença, local de download.  
            Equipamentos: local de instalação e acessórios.)
        </td>
    </tr>

    <tr>
        <td class="campoLabel">Observações:</td>
        <td colspan="5">(Caso necessário, informações adicionais.)</td>
    </tr>
</table>

<!-- SERVIÇOS -->
<table>
    <tr><th class="titulo" colspan="5">Serviços</th></tr>

    <tr>
        <td class="campoLabel">Hora Início</td>
        <td class="campoLabel">Hora Término</td>
        <td class="campoLabel">Atividade</td>
        <td class="campoLabel">Técnico</td>
        <td class="campoLabel">Tempo Total</td>
    </tr>

    <tr>
        <td></td><td></td><td></td><td></td><td></td>
    </tr>

    <tr>
        <td></td><td></td><td></td><td></td><td></td>
    </tr>
</table>

<!-- ASSINATURAS -->
<div class="assinaturas">
    _____________________________________ <br>
    Técnicos Executores
</div>

<div class="email">
    Email para envio: <a href="#">empresa@empresa.com.br</a>
</div>

</body>
</html>
