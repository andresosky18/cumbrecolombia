<?php
// 1. CONFIGURACIÓN DE CONEXIÓN
$host = '127.0.0.1';
$dbname = 'cumbreco_certificados';
$username = 'cumbreco_certificados';
$password = 'CumbreColombia.com';

$conexion = mysqli_connect($host, $username, $password, $dbname);

// 2. CAPTURAR LA EMPRESA
$empresa_slug = isset($_GET['empresa']) ? mysqli_real_escape_string($conexion, $_GET['empresa']) : 'ips-cumbre';
$titulo_display = str_replace('-', ' ', $empresa_slug);

// 3. ASIGNACIÓN DE COLORES DINÁMICOS (Sin romper el diseño claro)
$color_hex = "#f97316"; // Naranja por defecto

switch ($empresa_slug) {
    case 'ips-cumbre':          $color_hex = "#0ea5e9"; break; // Azul
    case 'cumbre-colombia':     $color_hex = "#f97316"; break; // Naranja
    case 'alturas-cumbre':      $color_hex = "#16a34a"; break; // Verde
    case 'caribe-cumbre':       $color_hex = "#eab308"; break; // Amarillo
    case 'alturas-protection':  $color_hex = "#64748b"; break; // Gris
}

// 4. CONSULTA SQL
$query = "SELECT * FROM normativas WHERE empresa = '$empresa_slug' ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo strtoupper($titulo_display); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        .sidebar-item:hover { background-color: #f1f5f9; }
        .sidebar-item.active { background-color: <?php echo $color_hex; ?>15; color: <?php echo $color_hex; ?>; }
        
        .accent-bg { background-color: <?php echo $color_hex; ?>; }
        .accent-text { color: <?php echo $color_hex; ?>; }
        .accent-border { border-color: <?php echo $color_hex; ?>; }
        .accent-shadow { shadow-color: <?php echo $color_hex; ?>; }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.6);
            transition: all 0.3s ease;
        }
        .glass-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="min-h-screen flex">

    <aside class="w-72 bg-white border-r border-slate-200 hidden lg:flex flex-col sticky top-0 h-screen">
        <div class="p-8 border-b border-slate-50 flex flex-col items-center">
             <img src="images/logon.webp" class="h-14 w-auto mb-4" alt="Logo">
             <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Unidades de Negocio</p>
        </div>
        
        <nav class="flex-1 p-6 space-y-2">
            <a href="?empresa=ips-cumbre" class="sidebar-item flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $empresa_slug == 'ips-cumbre' ? 'active' : 'text-slate-500'; ?>">
                <i data-lucide="heart-pulse" class="w-5 h-5"></i> <span class="font-bold text-sm">IPS Cumbre</span>
            </a>
            <a href="?empresa=cumbre-colombia" class="sidebar-item flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $empresa_slug == 'cumbre-colombia' ? 'active' : 'text-slate-500'; ?>">
                <i data-lucide="activity" class="w-5 h-5"></i> <span class="font-bold text-sm">Cumbre Colombia</span>
            </a>
            <a href="?empresa=alturas-cumbre" class="sidebar-item flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $empresa_slug == 'alturas-cumbre' ? 'active' : 'text-slate-500'; ?>">
                <i data-lucide="medal" class="w-5 h-5"></i> <span class="font-bold text-sm">Alturas Cumbre</span>
            </a>
            <a href="?empresa=caribe-cumbre" class="sidebar-item flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $empresa_slug == 'caribe-cumbre' ? 'active' : 'text-slate-500'; ?>">
                <i data-lucide="shield" class="w-5 h-5"></i> <span class="font-bold text-sm">Caribe Cumbre</span>
            </a>
            <a href="?empresa=alturas-protection" class="sidebar-item flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $empresa_slug == 'alturas-protection' ? 'active' : 'text-slate-500'; ?>">
                <i data-lucide="hard-hat" class="w-5 h-5"></i> <span class="font-bold text-sm">Protection System</span>
            </a>
        </nav>

        <div class="p-6 border-t border-slate-50">
            <a href="index.html" class="flex items-center gap-3 p-3 text-slate-400 hover:text-slate-800 transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i> <span class="text-sm font-semibold">Regresar al sitio</span>
            </a>
        </div>
    </aside>

    <main class="flex-1">
        
        <header class="bg-white px-8 py-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight uppercase italic flex items-center gap-3">
                    <span class="w-2 h-8 accent-bg rounded-full"></span>
                    <?php echo $titulo_display; ?>
                </h1>
                <p class="text-slate-400 text-sm mt-1 font-medium pl-5">Documentación técnica y legal autorizada</p>
            </div>
            
            <div class="bg-slate-50 px-5 py-2.5 rounded-2xl border border-slate-100">
                <span class="accent-text font-extrabold text-xs uppercase tracking-widest">
                    Unidad Activa
                </span>
            </div>
        </header>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                
                <?php if(mysqli_num_rows($resultado) > 0): ?>
                    <?php while($doc = mysqli_fetch_assoc($resultado)): ?>
                        
                        <div class="glass-card rounded-[2.5rem] p-8 group relative overflow-hidden shadow-sm">
                            <div class="flex justify-between items-start mb-8">
                                <div class="accent-bg text-white p-4 rounded-3xl shadow-lg transition-transform group-hover:scale-110">
                                    <i data-lucide="file-text" class="w-6 h-6"></i>
                                </div>
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">
                                    PDF / NORMA
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-800 leading-tight mb-8 min-h-[50px]">
                                <?php echo htmlspecialchars($doc['nombre_documento']); ?>
                            </h3>

                            <a href="<?php echo $doc['url_archivo']; ?>" target="_blank" 
                               class="w-full bg-slate-900 text-white py-4 rounded-[1.5rem] font-bold flex items-center justify-center gap-3 hover:opacity-90 transition-all duration-300 shadow-xl">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                                VER DOCUMENTO
                            </a>
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full py-24 text-center glass-card rounded-[3rem] border-2 border-dashed border-slate-100">
                        <i data-lucide="folder-search" class="w-12 h-12 text-slate-200 mx-auto mb-4"></i>
                        <p class="text-slate-400 font-bold uppercase tracking-widest">No hay documentos cargados</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>