
</div>
<footer>
    <hr>
    <p>&copy;  Programacion Web 3 - 2025 - Joe</p>
</footer>

<script>
    function Confirmar(Mensaje){
        return (confirm(Mensaje))?true:false;
    }
</script>
<?php if(isset($mostrarModal) && $mostrarModal) { ?>
    <script>
        $('#ModalAgregar').modal('show');
    </script>
<?php } ?>



</body>
</html>