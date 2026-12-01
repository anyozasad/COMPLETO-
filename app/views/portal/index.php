<?php
$esc = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
$base = BASE_URL;
$logueado = !empty($_SESSION['portal_cliente_id']);
$mensajes = [
  'reserva_invalida'=>'Selecciona una fecha futura o de hoy y una hora válida.',
  'ocupada'=>'Ya hay otra reserva activa en ese horario.',
  'guardar'=>'La reserva no se pudo guardar.',
  'cancelar'=>'No se puede cancelar esa reserva.',
  'credenciales'=>'Correo o contraseña incorrectos, o cuenta desactivada.',
  'registro'=>'No fue posible registrar la cuenta. Revisa los datos.',
  'datos'=>$_SESSION['portal_error_registro'] ?? 'Datos de registro incorrectos.'
];
$exitos = [
 'reservada'=>'Tu sesión quedó registrada como pendiente de confirmación.',
 'cancelada'=>'Se canceló la sesión.',
 'registrado'=>'La cuenta se creó. Entra con tus credenciales.'
];
unset($_SESSION['portal_error_registro']);
$nombreCorto = explode(' ', trim((string)($_SESSION['portal_nombre'] ?? 'Socio')))[0] ?: 'Socio';
$reservasActivas = array_values(array_filter($misReservas ?? [], static fn($r) =>
    in_array((string)($r['estado'] ?? ''), ['pendiente','confirmada'], true)
    && (string)($r['fecha'] ?? '') >= date('Y-m-d')));
usort($reservasActivas, static fn($a,$b) =>
    strcmp((string)$a['fecha'].' '.(string)$a['hora'], (string)$b['fecha'].' '.(string)$b['hora']));
$proximaReserva = $reservasActivas[0] ?? null;
$tieneRutina = !empty($rutina) || !empty($programa);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mallqui Gym | <?= $esc(ucfirst($vista)) ?></title>
<link rel="stylesheet" href="<?= $esc($base) ?>/css/gym-theme.css">
<style>
:root{--primary:#6d28d9;--ink:#1f2937;--muted:#64748b;--bg:#f8fafc;--line:#e2e8f0}
*{box-sizing:border-box}
body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;margin:0;background:var(--bg);color:var(--ink);line-height:1.5}
a{color:var(--primary);text-decoration:none}
.top{background:#fff;border-bottom:1px solid var(--line)}
.wrap{max-width:1160px;margin:0 auto;padding:0 20px}
.nav{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:76px;flex-wrap:wrap}
.logo{display:flex;align-items:center;gap:10px;font-size:1.25rem;font-weight:800;color:var(--ink)}
.logo img{width:42px;height:42px;object-fit:contain}
.links{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.links a{font-weight:600}
.btn{display:inline-flex;align-items:center;justify-content:center;border:1px solid transparent;background:var(--primary);color:#fff;border-radius:12px;padding:11px 16px;font:600 1rem system-ui;cursor:pointer;text-align:center}
.btn:hover{filter:brightness(.92);color:#fff}
.btn.alt{background:#fff;color:var(--primary);border-color:#c4b5fd}
.btn.red{color:#b91c1c;border-color:#fecaca;background:white}
main{padding:36px 0 60px}
.hero{padding:44px;background:#fff;border-radius:22px;box-shadow:0 10px 40px #1f293708;border:1px solid var(--line)}
.hero h1{font-size:clamp(1.65rem,3vw,2.8rem);line-height:1.15;max-width:700px;margin:0 0 12px}
p.lead{color:var(--muted);font-size:1.05rem;max-width:670px}
section{margin:35px 0}
section h2{margin:0 0 14px;font-size:1.45rem}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.panel{background:#fff;border:1px solid var(--line);border-radius:16px;padding:20px;box-shadow:0 4px 18px #1f293705}
.panel h3{margin:0 0 8px;font-size:1.12rem}
.meta{color:var(--muted);font-size:.9rem}
.product{padding:0;overflow:hidden}
.product img,.placeholder{width:100%;height:185px;object-fit:cover}
.placeholder{display:flex;align-items:center;justify-content:center;background:#eef2ff;color:var(--muted);font-size:2rem}
.product .inside{padding:16px}
.price{font-weight:800;color:var(--primary)}
form.form{max-width:560px;margin:0 auto;background:#fff;border:1px solid var(--line);border-radius:20px;padding:28px}
label{display:block;font-weight:650;margin-top:14px;margin-bottom:5px}
input,select,textarea{font:inherit;width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:10px;background:white;color:var(--ink)}
input:focus,select:focus{outline:2px solid #ddd6fe;border-color:var(--primary)}
.actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:20px}
.alert{padding:14px 18px;border-radius:12px;margin-bottom:20px;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412}
.alert.ok{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.small{font-size:.88rem;color:var(--muted)}
.tableWrap{overflow:auto}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px;border-bottom:1px solid var(--line);white-space:nowrap}
.badge{display:inline-block;border-radius:100px;background:#ede9fe;color:#5b21b6;padding:5px 10px;font-size:.8rem;font-weight:650}
.note{background:#fff;color:var(--muted);font-size:.95rem}
footer{text-align:center;padding:25px;border-top:1px solid var(--line)}
@media(max-width:600px){.nav{padding:12px 0}.links{gap:8px}.hero{padding:26px 20px}main{padding-top:20px}form.form{padding:20px}}
</style>
<link rel="stylesheet" href="<?= $esc($base) ?>/css/portal-premium.css?v=20261201">
</head>
<body class="portal-site">
<header class="top"><div class="wrap nav">
<a class="logo" href="<?= $esc($base) ?>/portal/index">
<img src="<?= $esc($base) ?>/img/logo_empresa.png" alt="Mallqui Gym">
<span><strong>Mallqui Gym</strong><small>FITNESS CLUB</small></span>
</a>
<nav class="links" aria-label="Menú principal">
<a href="<?= $esc($base) ?>/portal/index#planes">Planes y rutinas</a>
<a href="<?= $esc($base) ?>/portal/index#productos">Productos</a>
<a href="<?= $esc($base) ?>/portal/index#reservas">Reservas</a>
<?php if (!$logueado): ?>
<a href="<?= $esc($base) ?>/portal/login">Ingresar</a>
<a class="btn" href="<?= $esc($base) ?>/portal/registrar">Registrarse</a>
<?php else: ?>
<span class="member-name"><?= $esc($nombreCorto) ?></span>
<form action="<?= $esc($base) ?>/portal/salir" method="post">
<input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_portal']) ?>">
<button type="submit" class="btn alt">Salir</button></form>
<?php endif; ?>
</nav>
</div></header>
<main><div class="wrap">
<?php if(isset($_GET['error'])): ?>
<div class="alert" role="alert"><?= $esc($mensajes[(string)$_GET['error']] ?? 'No se pudo completar la operación.') ?></div>
<?php endif; ?>
<?php if(isset($_GET['success'])): ?>
<div class="alert ok" role="status"><?= $esc($exitos[(string)$_GET['success']] ?? 'Operación correcta.') ?></div>
<?php endif; ?>
<?php if($vista==='registrar'): ?>
<div class="auth-shell">
<aside class="auth-aside">
<div><span class="kicker">FORMA PARTE DEL CAMBIO</span>
<h1>Comienza tu mejor versión.</h1>
<p>Tu rutina, tus sesiones y tus metas en un solo espacio.</p></div>
<div class="auth-highlight"><strong>Bienvenido a Mallqui Gym</strong><p>Un entrenamiento más organizado empieza aquí.</p></div>
</aside>
<div class="auth-form-area">
<h2>Crear cuenta de socio</h2><p class="small">Completa los datos para acceder a tu espacio personal.</p>
<form class="form" action="<?= $esc($base) ?>/portal/guardarRegistro" method="post">
<input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_portal']) ?>">
<label for="nombre">Nombre completo</label><input id="nombre" name="nombre" maxlength="100" required>
<label for="dni">DNI (8 dígitos)</label><input id="dni" name="dni" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" required>
<label for="email">Correo electrónico</label><input id="email" name="email" type="email" maxlength="190" required>
<label for="telefono">Teléfono</label><input id="telefono" name="telefono" inputmode="tel" maxlength="15" pattern="[0-9]*">
<label for="password">Contraseña (mínimo 10 caracteres)</label><input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
<p class="small">Tu perfil queda pendiente de validación administrativa. Si tu DNI ya existe, consulta al administrador para vincular tu cuenta de forma segura.</p>
<div class="actions"><button class="btn" type="submit">Crear cuenta</button><a href="<?= $esc($base) ?>/portal/login">Ya tengo cuenta</a></div>
</form>
</div></div>
<?php elseif($vista==='login'): ?>
<div class="auth-shell">
<aside class="auth-aside">
<div><span class="kicker">BIENVENIDO DE NUEVO</span>
<h1>Más cerca de tus metas, cada día.</h1>
<p>Retoma tu entrenamiento y consulta tu progreso desde un lugar.</p></div>
<div class="auth-highlight"><strong>Mallqui Gym</strong><p>Regresa a tu rutina. Tu mejor versión continúa.</p></div>
</aside>
<div class="auth-form-area">
<h2>Iniciar sesión</h2><p class="small">Ingresa con tus credenciales para continuar.</p>
<form class="form" action="<?= $esc($base) ?>/portal/autenticar" method="post">
<input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_portal']) ?>">
<label for="correo">Correo</label><input id="correo" name="email" type="email" autocomplete="username" required>
<label for="clave">Contraseña</label><input id="clave" name="password" type="password" autocomplete="current-password" required>
<div class="actions"><button type="submit" class="btn">Ingresar</button><a href="<?= $esc($base) ?>/portal/registrar">Crear cuenta</a></div>
</form>
</div></div>
<?php else: ?>
<div class="hero">
  <div class="hero-copy">
    <span class="kicker"><?= $logueado ? 'TU ESPACIO DE ENTRENAMIENTO' : 'BIENVENIDO A MALLQUI GYM' ?></span>
    <h1><?php if($logueado): ?>¡Hola, <?= $esc($nombreCorto) ?>! Tu siguiente logro empieza aquí.<?php else: ?>Entrena con propósito. Vive tu mejor versión.<?php endif; ?></h1>
    <p class="lead"><?php if($logueado): ?>Consulta tu rutina, gestiona tus reservas y descubre los productos disponibles en un espacio creado para ti.<?php else: ?>Conoce a tu entrenador, descubre nuestros productos y comienza tu camino fitness.<?php endif; ?></p>
    <div class="actions"><a class="btn" href="#reservas"><?= $logueado ? 'Agendar entrenamiento' : 'Conocer reservas' ?> ↗</a><a class="btn alt" href="#planes">Ver mi entrenamiento</a></div>
  </div>
  <div class="hero-aside" aria-hidden="true">
    <div class="hero-emblem"><div class="emblem-ring">MG</div></div>
    <div class="hero-summary">
      <?php if($logueado && $proximaReserva): ?><strong><?= $esc(date('d/m',strtotime((string)$proximaReserva['fecha']))) ?> · <?= $esc(substr((string)$proximaReserva['hora'],0,5)) ?></strong><span>Tu siguiente reserva · <?= $esc($proximaReserva['estado']) ?></span>
      <?php elseif($logueado): ?><strong>Tu próxima meta</strong><span>Reserva una sesión y sigue avanzando.</span>
      <?php else: ?><strong>Entrena a tu ritmo</strong><span>Un lugar para empezar y seguir creciendo.</span><?php endif; ?>
    </div>
  </div>
</div>
<?php if($logueado): ?>
<div class="metric-grid" aria-label="Resumen real de tu cuenta">
  <div class="metric"><div class="metric-icon" aria-hidden="true">✓</div><div><strong><?= count($reservasActivas) ?></strong><span>Próximas reservas activas</span></div></div>
  <div class="metric"><div class="metric-icon" aria-hidden="true">◎</div><div><strong><?= $tieneRutina ? 'Asignada' : 'Pendiente' ?></strong><span>Estado de tu rutina</span></div></div>
  <div class="metric"><div class="metric-icon" aria-hidden="true">★</div><div><strong><?= $esc(ucfirst((string)($cliente['estado'] ?? 'pendiente'))) ?></strong><span>Estado de tu cuenta</span></div></div>
</div>
<?php endif; ?>

<section id="planes">
<div class="section-heading"><div><span class="kicker">TU CAMINO FITNESS</span><h2>Entrenamiento personalizado</h2><p>Tu entrenador y tu rutina actual, con datos del gimnasio.</p></div><a class="section-link" href="#reservas">Programar sesión ↗</a></div>
<div class="feature-grid">
<div class="panel trainer-card"><p class="panel-eyebrow">ACOMPAÑAMIENTO PROFESIONAL</p>
<h3>Tu entrenador</h3>
<?php if($entrenador): ?>
<?php $fotoEntrenador=(string)($entrenador['foto']??'');
$fotoValida=$fotoEntrenador!=='' && basename($fotoEntrenador)===$fotoEntrenador &&
  is_file(__DIR__.'/../../../public/img/entrenadores/'.$fotoEntrenador); ?>
<?php if($fotoValida): ?>
<img src="<?= $esc($base.'/img/entrenadores/'.rawurlencode($fotoEntrenador)) ?>"
     alt="Fotografía del entrenador principal" loading="lazy"
     class="trainer-photo">
<?php else: ?><div class="trainer-fallback" role="img" aria-label="Mallqui Gym">MG</div><?php endif; ?>
<h3><?= $esc($entrenador['nombre']) ?></h3><div class="trainer-row"><span class="online-dot" aria-hidden="true"></span><span class="small">Entrenador principal</span></div>
<?php else: ?><p class="meta">El gimnasio todavía no ha registrado un entrenador activo.</p><?php endif; ?>
<p class="small">Coordina tus objetivos y tu próximo entrenamiento en tus sesiones.</p>
</div>
<div class="panel routine-card"><p class="panel-eyebrow">PLAN PERSONALIZADO</p><h3>Mi rutina de hoy</h3>
<?php if(!$logueado): ?>
<p class="meta">Inicia sesión para consultar la rutina asignada a tu cuenta.</p>
<?php elseif(!$rutina && !$programa): ?>
<p class="meta">Aún no tienes una rutina asignada. El entrenador puede registrarla en Seguimiento o Rutinas por nivel.</p>
<?php elseif(!$rutina && $programa): ?>
<p class="meta">Nivel: <?= $esc(ucfirst($programa['nivel'])) ?> · Tipo: <?= $esc(ucfirst($programa['tipo'])) ?></p>
<div class="routine-content"><?= $esc(RutinaRecomendada::propuesta($programa['nivel'],$programa['tipo'],(int)date('N'))) ?></div>
<p class="small">Próxima revisión: <?= $esc($programa['fecha_revision']) ?>. Consulta con el entrenador antes de aumentar la intensidad.</p>
<?php else:
$dia = (int)date('N');
$campo = $dia <= 6 ? 'dia'.$dia : null;
?>
<p class="meta">Rutina de hoy · <?= $esc(date('d/m/Y')) ?></p>
<div class="routine-content"><?= nl2br($esc($campo ? ($rutina[$campo] ?? 'Día de descanso') : 'Día de descanso')) ?></div>
<p class="small"><?= $esc($rutina['observaciones'] ?? '') ?></p>
<?php endif; ?>
</div>
</div>
</section>

<section id="productos">
<div class="section-heading"><div><span class="kicker">EQUÍPATE PARA ENTRENAR</span><h2>Productos del gimnasio</h2><p>Artículos reales del inventario, con precios y disponibilidad.</p></div></div>
<?php $categoriasProducto = array_values(array_unique(array_map(static fn($p) => (string)$p['categoria'], $productos))); sort($categoriasProducto, SORT_NATURAL | SORT_FLAG_CASE); ?>
<div class="shop-toolbar" role="search" aria-label="Buscar productos">
<div class="search-field"><input type="search" id="buscar-producto" placeholder="Buscar producto por nombre..." aria-label="Buscar producto"></div>
<select id="categoria-producto" aria-label="Filtrar por categoría"><option value="">Todas las categorías</option><?php foreach($categoriasProducto as $cat): ?><option value="<?= $esc($cat) ?>"><?= $esc($cat) ?></option><?php endforeach; ?></select>
<span class="stock-count" id="resultados-productos" aria-live="polite"><?= count($productos) ?> productos</span>
</div>
<div class="grid product-grid" id="product-grid">
<?php foreach($productos as $p):
$imagen = (string)($p['foto'] ?? '');
$valida = $imagen!=='' && basename($imagen)===$imagen &&
  is_file(__DIR__.'/../../../public/img/productos/'.$imagen);
?>
<article class="panel product" data-name="<?= $esc($p['nombre']) ?>" data-category="<?= $esc($p['categoria']) ?>">
<div class="product-image"><span class="product-badge <?= (int)$p['stock'] > 0 ? '' : 'out' ?>"><?= (int)$p['stock'] > 0 ? 'Disponible' : 'Agotado' ?></span>
<?php if($valida): ?>
<img alt="<?= $esc($p['nombre']) ?>" src="<?= $esc($base.'/img/productos/'.rawurlencode($imagen)) ?>" loading="lazy">
<?php else: ?><div class="placeholder" role="img" aria-label="Producto sin fotografía">MG</div><?php endif; ?>
</div>
<div class="inside">
<p class="product-category"><?= $esc($p['categoria']) ?></p>
<h3><?= $esc($p['nombre']) ?></h3>
<div class="product-footer"><div><span class="small">Precio en gimnasio</span><div class="price">S/ <?= number_format((float)$p['precio_venta'],2) ?></div></div><span class="small"><?= (int)$p['stock'] ?> disponibles</span></div>
</div></article>
<?php endforeach; ?>
<?php if(!$productos): ?><p class="meta">No hay productos activos publicados.</p><?php endif; ?>
</div>
<p id="products-empty" hidden>No encontramos productos con esos filtros. Prueba otra búsqueda.</p>
</section>

<section id="reservas"><div class="section-heading"><div><span class="kicker">TU PRÓXIMO PASO</span><h2>Reserva tu entrenamiento</h2><p>Elige fecha, hora y tipo de sesión. Revisa la confirmación desde tu cuenta.</p></div></div>
<?php if(!$logueado): ?>
<div class="panel empty-state"><h3>Gestiona tus sesiones desde tu cuenta</h3><p>Ingresa para solicitar y consultar tus sesiones.</p>
<a class="btn" href="<?= $esc($base) ?>/portal/login">Ingresar a mi cuenta</a></div>
<?php else: ?>
<div class="booking-layout"><div class="panel booking-form"><h3>Solicita una sesión</h3><p class="small">Elige el horario que mejor se adapte a tu entrenamiento.</p><form action="<?= $esc($base) ?>/portal/reservar" method="post">
<input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_portal']) ?>">
<div class="grid">
<div><label for="fecha">Fecha</label><input id="fecha" type="date" name="fecha" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required></div>
<div><label for="hora">Hora</label><input id="hora" name="hora" type="time" value="09:00" required></div>
</div>
<label for="tipo">Tipo de sesión</label>
<select id="tipo" name="tipo"><option value="sesion">Entrenamiento</option><option value="clase">Clase</option><option value="evaluacion">Evaluación</option></select>
<div class="actions"><button class="btn" type="submit">Solicitar reserva</button></div>
</form>
<div class="booking-info"><div class="booking-step"><b>1</b><span>Selecciona fecha y hora.</span></div><div class="booking-step"><b>2</b><span>Envía tu solicitud.</span></div><div class="booking-step"><b>3</b><span>Revisa la confirmación en Mis reservas.</span></div></div>
</div>
<div class="panel bookings-panel"><h3>Mis reservas</h3><p class="small">Consulta o cancela tus reservas activas.</p>
<div class="tableWrap"><table>
<thead><tr><th>Fecha</th><th>Hora</th><th>Tipo</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
<?php foreach($misReservas as $r): ?>
<tr>
<td><?= $esc($r['fecha']) ?></td><td><?= $esc(substr($r['hora'],0,5)) ?></td>
<td><?= $esc($r['tipo']) ?></td><td><span class="badge <?= $esc($r['estado']) ?>"><?= $esc(ucfirst($r['estado'])) ?></span></td>
<td>
<?php if(in_array($r['estado'],['pendiente','confirmada'],true) && $r['fecha']>=date('Y-m-d')): ?>
<form method="post" action="<?= $esc($base) ?>/portal/cancelar">
<input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_portal']) ?>">
<input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<button class="btn red" type="submit">Cancelar</button></form>
<?php else: ?>—<?php endif; ?>
</td></tr>
<?php endforeach; ?>
<?php if(!$misReservas): ?><tr><td colspan="5">Todavía no tienes reservas.</td></tr><?php endif; ?>
</tbody></table></div></div></div>
<?php endif; ?>
</section>
<?php endif; ?>
</div></main>
<footer><div class="wrap"><strong>MALLQUI GYM</strong><span>Entrena con propósito. Cada paso cuenta.</span><span>© <?= date('Y') ?> Mallqui Gym</span></div></footer>
<script>
(function(){
  const input=document.getElementById('buscar-producto'),category=document.getElementById('categoria-producto');
  const counter=document.getElementById('resultados-productos'),empty=document.getElementById('products-empty');
  const cards=Array.from(document.querySelectorAll('#product-grid .product'));
  if(input&&category){
    const normalizar=text=>String(text||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLocaleLowerCase('es').trim();
    const filtrar=()=>{
      const texto=normalizar(input.value),cat=normalizar(category.value);
      let visibles=0;
      for(const card of cards){
        const match=normalizar(card.dataset.name).includes(texto)&&(!cat||normalizar(card.dataset.category)===cat);
        card.hidden=!match;card.style.display=match?'':'none';if(match)visibles++;
      }
      if(counter)counter.textContent=visibles+' '+(visibles===1?'producto':'productos');
      if(empty)empty.hidden=visibles!==0||cards.length===0;
    };
    input.addEventListener('input',filtrar);category.addEventListener('change',filtrar);
  }
  document.querySelectorAll('form[action$="/portal/cancelar"]').forEach(form=>{
    form.addEventListener('submit',event=>{
      if(!window.confirm('¿Quieres cancelar esta reserva?'))event.preventDefault();
    });
  });
})();
</script>
</body>
</html>
