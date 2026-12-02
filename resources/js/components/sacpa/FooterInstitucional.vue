<script setup lang="ts">
const anioActual = new Date().getFullYear();
</script>

<template>
    <footer class="main-footer" role="contentinfo">
        <div class="footer-bottom">
            <div class="footer-bottom-flex">
                <div class="footer-copy-left">
                    UNAM<br />
                    Hecho en México<br />
                    D.R. &copy; {{ anioActual }}
                </div>
                <div class="footer-copy-right">
                    Esta página puede ser reproducida con fines no lucrativos,
                    siempre y cuando no se mutile, se cite la fuente completa y
                    su dirección electrónica. De otra forma requiere permiso
                    previo por escrito de la institución.
                    <a
                        href="https://www.fca.unam.mx/docs/aviso_privacidad.pdf"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        AVISO DE PRIVACIDAD</a
                    >. Sitio web administrado por el Centro de Informática de la
                    Facultad de Contaduría y Administración (<a
                        href="https://cifca.fca.unam.mx/"
                        target="_blank"
                        rel="noopener noreferrer"
                        >CIFCA</a
                    >).
                    <div class="footer-links-legales">
                        <a
                            href="https://www.fca.unam.mx/docs/permanentes/seguridad.pdf"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Documento de Seguridad
                        </a>
                        |
                        <a
                            href="https://www.fca.unam.mx/docs/permanentes/aws.pdf"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Instrumento Jurídico
                        </a>
                        |
                        <a
                            href="https://www.fca.unam.mx/docs/permanentes/aviso_simplificado.pdf"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Aviso Simplificado
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.main-footer {
    --unam-oro: #c5911a;
    width: 100%;
    box-sizing: border-box;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    background: #081420;
    margin-top: auto;
}

.footer-bottom {
    background: #081420;
    padding: 10px 0;
    color: white;
    font-size: 0.72rem;
    border-top: 2px solid var(--unam-oro);
}

.footer-bottom-flex {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 28px;
}

.footer-copy-left {
    flex-shrink: 0;
    line-height: 1.4;
    color: #ffffff;
    white-space: nowrap;
}

.footer-copy-right {
    flex: 1;
    text-align: justify;
    line-height: 1.45;
    color: #cbd5e1;
}

.footer-copy-right a {
    color: var(--unam-oro);
    text-decoration: none;
    font-weight: 500;
}

.footer-copy-right a:hover {
    text-decoration: underline;
}

.footer-links-legales {
    margin-top: 4px;
}

@media (max-width: 991.98px) {
    .footer-bottom-flex {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
    }

    .footer-copy-left,
    .footer-copy-right {
        width: 100%;
        text-align: center;
    }
}
</style>
