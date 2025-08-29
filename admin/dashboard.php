<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../db.php';
$reservas = $conn->query("SELECT * FROM bingo_reservas ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Administración - Bingo Night</title>
    <link rel="icon" href="../assets/logo.ico" type="image/x-icon">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 1rem;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        header h1 {
            margin: 0;
            font-size: 1.8rem;
            color: #1a73e8;
        }

        .btn {
            background-color: #1a73e8;
            color: white;
            padding: 0.7rem 1.2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 1rem;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #1558b0;
        }

        .tabla-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 0.9rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #f0f0f0;
            color: #333;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        @media (max-width: 600px) {

            th,
            td {
                padding: 0.6rem;
                font-size: 0.9rem;
            }

            header h1 {
                font-size: 1.4rem;
            }

            .btn {
                font-size: 0.9rem;
                padding: 0.6rem 1rem;
            }

            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>Panel de Administración</h1>
        <div>
            <button class="btn" id="btnExportar" style="background-color: #43a047;">📥 Exportar a Excel</button>
            <a href="logout.php" class="btn" style="background-color: #e53935;">🔒 Cerrar sesión</a>
        </div>
    </header>

    <div class="tabla-container">
        <table id="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                    <th>Comprobante</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $reservas->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['nombre']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= (int) $r['cantidad'] ?></td>
                        <td><?= date("d/m/Y H:i", strtotime($r['fecha'])) ?></td>
                        <td>
                            <?php if (!empty($r['comprobante'])): ?>
                                <a href="../assets/comprobante/<?= urlencode($r['comprobante']) ?>" target="_blank">📎 Ver</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- script para exportar a Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.2/xlsx.full.min.js"></script>
    <script>
        const $btnExportar = document.querySelector("#btnExportar"),
            $tabla = document.querySelector("#tabla");

        $btnExportar.addEventListener("click", function () {
            let data = [];
            let rows = $tabla.querySelectorAll("tr");

            rows.forEach((row) => {
                let rowData = [];
                row.querySelectorAll("th, td").forEach((cell, index) => {
                    if (index === 4) { // Columna comprobante
                        const link = cell.querySelector("a");
                        if (link) {
                            rowData.push(link.href); // Inserta el enlace absoluto
                        } else {
                            rowData.push("—");
                        }
                    } else {
                        rowData.push(cell.textContent.trim());
                    }
                });
                data.push(rowData);
            });

            let wb = XLSX.utils.book_new();
            let ws = XLSX.utils.aoa_to_sheet(data);

            ws['!cols'] = [
                { wpx: 120 }, // Nombre
                { wpx: 200 }, // Email
                { wpx: 80 },  // Cantidad
                { wpx: 140 }, // Fecha
                { wpx: 300 }  // Comprobante (enlace)
            ];

            XLSX.utils.book_append_sheet(wb, ws, "Reporte de reservas");
            XLSX.writeFile(wb, "Reporte_de_reservas.xlsx");
        });

    </script>

</body>

</html>