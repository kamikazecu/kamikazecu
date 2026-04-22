# Proyecto PHP: Demo Pasarela de Pago (CubaPay/TropyPay)

Este repositorio incluye una demo funcional en `contratos v2/` pensada para hosting básico (como IONOS):

- Registro de operador con aceptación contractual.
- Comisión fija de 1% por transacción.
- Dashboard con cálculo automático:
  - **Total cobrado al cliente = monto + 1%**.
  - **Monto enviado a banco destino = monto - 1%**.
- Integración preparada para API real de **TropyPay** o **CubaPay** vía `cURL`.
- Modo **mock** para pruebas sin credenciales.

## Archivos principales

- `contratos v2/registro.php`: alta de usuario + aceptación de contrato.
- `contratos v2/login.php`: acceso al sistema.
- `contratos v2/pasarela.php`: dashboard y ejecución de operaciones.
- `contratos v2/payment_provider.php`: adaptador API (mock/live).
- `contratos v2/basedatos.sql`: esquema MySQL completo.

## Configuración rápida (IONOS o similar)

1. Crear BD MySQL e importar `contratos v2/basedatos.sql`.
2. Editar `contratos v2/db.php` con host, base de datos, usuario y password.
3. Subir archivos por FTP al hosting.
4. Abrir `registro.php` para crear operador y aceptar contrato.

## Variables de entorno para API real

Si quieres usar APIs reales, define variables en el entorno PHP:

```bash
PAYMENT_MODE=live
TROPIPAY_BASE_URL=https://api.tropipay.com/v1
TROPIPAY_API_KEY=tu_api_key
CUBAPAY_BASE_URL=https://api.cubapay.example/v1
CUBAPAY_API_KEY=tu_api_key
```

> Si `PAYMENT_MODE` no está en `live`, la app usa modo demo simulado.

## Nota de cumplimiento

Para producción real, añade validaciones KYC/AML, firmas de webhook, cifrado de datos sensibles y auditoría legal según el país destino.
