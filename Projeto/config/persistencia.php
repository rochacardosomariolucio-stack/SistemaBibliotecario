<?php
// Arquivo: config/persistencia.php
$conexao = null;

function conectarSGBD($host, $usuario, $senha, $banco)
{
    global $conexao;
    $conexao = mysqli_connect($host, $usuario, $senha, $banco);
    if (!$conexao) {
        die("Falha na conexão: " . mysqli_connect_error());
    }
}

function desconectarSGBD()
{
    global $conexao;
    if ($conexao) {
        mysqli_close($conexao);
    }
}

function executarSQL($sql, $tipos, $valores)
{
    global $conexao;
    if (!$conexao) return;
    $stmt = mysqli_prepare($conexao, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, $tipos, ...$valores);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

function consultarSQL($sql, $tipos = null, $valores = null)
{
    global $conexao;
    if (!$conexao) return false;
    $stmt = mysqli_prepare($conexao, $sql);
    if ($stmt) {
        if ($tipos && $valores) {
            mysqli_stmt_bind_param($stmt, $tipos, ...$valores);
        }
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }
    return false;
}

function obterLinha($resultado)
{
    if ($resultado && $resultado instanceof mysqli_result) {
        return mysqli_fetch_assoc($resultado);
    }
    return null;
}

function obterNumLinhas($resultado)
{
    if ($resultado && $resultado instanceof mysqli_result) {
        return mysqli_num_rows($resultado);
    }
    return 0;
}
