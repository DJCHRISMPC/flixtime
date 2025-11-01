<?php
// Cria sessão do Stripe Checkout (assinatura) e redireciona
require_once __DIR__.'/inc/functions.php';
$secret = getenv('STRIPE_SECRET_KEY') ?: '';
if (!$secret) { die('Defina STRIPE_SECRET_KEY no servidor.'); }
$price_id = $_POST['price_id'] ?? '';
if (!$price_id) { die('price_id não informado.'); }
$origin = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];
$success_url = $origin . '/index.php?success=1';
$cancel_url = $origin . '/cart.php';

$data = http_build_query([
  'mode'=>'subscription',
  'success_url'=>$success_url,
  'cancel_url'=>$cancel_url,
  'line_items[0][price]'=>$price_id,
  'line_items[0][quantity]'=>1
]);

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$secret,'Content-Type: application/x-www-form-urlencoded'],
  CURLOPT_POSTFIELDS=>$data]);
$res = curl_exec($ch); if($res===false){ die('Erro Stripe: '.curl_error($ch)); }
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
$payload = json_decode($res,true);
if($code>=200 && $code<300 && isset($payload['url'])){ header('Location: '.$payload['url']); exit; }
http_response_code(500); echo '<pre>'.htmlspecialchars($res,ENT_QUOTES,'UTF-8').'</pre>';
?>