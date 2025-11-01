<?php require_once __DIR__.'/inc/db.php'; include __DIR__.'/header.php'; ?>
<div class="hero">
  <div class="hero-card">
    <h1>Bem-vindo ao Flix Time</h1>
    <h3>Um mundo de entretenimento</h3>
    <p>Assine e tenha acesso a canais, filmes e séries — com os mesmos recursos em todos os planos.</p>
    <div style="display:flex;gap:10px;margin-top:12px"><a class="btn" href="/plans.php">Ver Planos</a><a class="btn secondary" href="/register.php">Criar Conta</a></div>
  </div>
  <div class="card">
    <img src="https://media.discordapp.net/attachments/1093309818506321933/1433638400811860049/conjunto-de-design-de-site-responsivo-gradiente_23-2149538358.png?ex=69056b4e&is=690419ce&hm=de9f2d9b29434e60273a6866ee7a0ea7033d39328af8104e908165789518ccc3&=&format=webp&quality=lossless" alt="banner"><div class="content"><div class="badge">Destaque</div><strong>Assista quando e onde quiser</strong><span class="muted">Compatível com múltiplos dispositivos.</span></div></div>
</div>
<section class="section"><h3>Filmes e séries famosas do catálogo</h3>
  <div class="grid">
    <?php foreach ([['O Poderoso Chefão','https://cdn.discordapp.com/attachments/1093309818506321933/1433635949778043030/9k.png?ex=69056906&is=69041786&hm=014358c580b20722159fcfd1692687677370a2ffa724b8cf017f21e0f45ba1e8&'],['Breaking Bad','https://cdn.discordapp.com/attachments/1093309818506321933/1433636522640412775/LBNHQWDC2VNS3DBON7MDWY6JEE.png?ex=6905698e&is=6904180e&hm=f983f349e65088ebbd70356368b102de2ed1fd51aee1f06be4663d67c2928ced&'],['Vikings','https://cdn.discordapp.com/attachments/1093309818506321933/1433636726688972991/2Q.png?ex=690569bf&is=6904183f&hm=52f8b57c8424da843bbcf441c8cf63b70172a4f3c57a44b11b4cfea9cfba3bd4&'],['Stranger Things','https://cdn.discordapp.com/attachments/1093309818506321933/1433637014116499677/Nova-temporada-de-Stranger-Things-deve-ser-a-conclusao-da-historia-Foto_-Netflix-Divulgacao.png?ex=69056a03&is=69041883&hm=0462bbd0fe61e97e1306e73cb86ebb930461cd6d077e63605442d93894ce46ab&'],['Interestelar','https://media.discordapp.net/attachments/1093309818506321933/1433637168311697628/9k.png?ex=69056a28&is=690418a8&hm=138507df4cbca50d5b74c952867f016fa3d670d201fae01ce880fa0f571e0fc3&=&format=webp&quality=lossless'],['Peaky Blinders','https://cdn.discordapp.com/attachments/1093309818506321933/1433637469915713587/2Q.png?ex=69056a70&is=690418f0&hm=fedf7f8f2024e4bce855b39c159f405472e8ff7e7103244b079f4d89d6a88c3f&']] as $c): ?>
    <div class="card"><img src="<?php echo h($c[1]); ?>" alt="<?php echo h($c[0]); ?>"><div class="content"><div class="badge">Catálogo</div><strong><?php echo h($c[0]); ?></strong></div></div>
    <?php endforeach; ?>
  </div>
</section>
<section class="section"><h3>Comentários de quem já aproveita</h3>
  <div class="grid">
    <?php foreach ([['João P.','Ótimo custo-benefício e catálogo top!',5],['Marina L.','Atendimento rápido e sem travar.',4],['Carlos A.','Assinei trimestral e curti muito.',5],['Ana S.','Interface simples e direta.',4]] as $r): ?>
    <div class="card"><div class="content"><div class="badge">Review</div><strong><?php echo h($r[0]); ?></strong><div class="stars"><?php echo stars($r[2]); ?></div><p style="color:#c9c9c9"><?php echo h($r[1]); ?></p></div></div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__.'/footer.php'; ?>