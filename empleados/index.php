<?php
require 'empleados.php';
include 'header.php';
?>
<h2>Lista de Empleados</h2>


  <form action="" method="POST" enctype="multipart/form-data">
    <div class="modal fade" id="ModalAgregar" tabindex="-1" role="dialog" aria-labelledby="ModalAgregar" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">AGREGAR EMPLEADO</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-row">
                <input type="hidden" name="txtID" value="<?php echo $txtID; ?>" id="txtID">
                <div class="form-group col-md-4">
                    <label for="txtNombre">NOMBRE </label>
                    <input type="text" class="form-control <?php echo (isset($error['Nombre']))?"is-invalid":""; ?> "  value="<?php echo $txtNombre; ?>" name="txtNombre" id="txtNombre" placeholder="NOMBRE">
                    <div class="invalid-feedback">
                        <?php echo (isset($error['Nombre']))?$error['Nombre']:""; ?>
                    </div>                  
                </div>
                <div class="form-group col-md-4">
                    <label for="txtApellidoP">APELLIDO PATERNO</label>
                    <input type="text"  value="<?php echo $txtApellidoP; ?>" class="form-control" name="txtApellidoP" id="txtApellidoP" placeholder="apelido paterno">
                </div>
                <div class="form-group col-md-4">
                    <label for="txtApellidoM">APELLIDO MATERNO</label>
                    <input type="text" value="<?php echo $txtApellidoP; ?>" class="form-control" name="txtApellidoM" id="txtApellidoM" placeholder="APELLIDO MATERNO">
                </div>
                <div class="form-group col-md-12">
                    <label for="txtCorreo">CORREO:</label>
                    <input type="text" value="<?php echo $txtCorreo; ?>" class="form-control" name="txtCorreo" id="txtCorreo" placeholder="CORREO">
                </div>
                <div class="form-group col-md-12">
                    <label for="txtFoto">FOTO:</label>
                    <?php if($txtFoto != "") {?>
                    <img class="img-thumbnail rounded mx-auto d-block"  width="100px" src="../img/<?php echo $txtFoto; ?>" alt="FOTO">
                    <?php }?>
                    <input type="file" accept="img/" name="txtFoto" id="txtFoto">
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button value="btnAgregar" <?php echo $accionAgregar;?> type="submit" class="btn btn-success" name="accion">AGREGAR</button>
            <button value="btnModificar" <?php echo $accionModificar;?> type="submit" class="btn btn-warning" name="accion">MODIFICAR</button>
            <button value="btnEliminar" onClick="return Confirmar('Quieres eliminar al empleado????'); " <?php echo $accionEliminar;?> type="button" class="btn btn-danger" name="accion">ELIMINAR</button>
            <button value="btnCancelar" <?php echo $accionCancelar;?> type="submit" class="btn btn-secondary" name="accion">CANCELAR</button>
          </div>
        </div>
      </div>
    </div>
    <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#ModalAgregar">
        Agregar Empleado +
    </button>
  </form>
  <br>
  <div class="row">
      <table class="table table-bordered">
          <thead class="thead-dark">
              <tr>
                  <th>ID</th>
                  <th>NOMBRE COMPLETO</th>
                  <th>CORREO</th>
                  <th>FOTO</th>
                  <th>ACCIONES</th>
              </tr>
          </thead>
          <?php foreach($listaEmpleados as $empleado) { ?>
          <tr>
              <td><?php echo $empleado['id']; ?></td>
              <td><?php echo $empleado['Nombre']; ?> <?php echo $empleado['ApellidoP']; ?> <?php echo $empleado['ApellidoM']; ?></td>
              <td><?php echo $empleado['Correo']; ?></td>
              <td> <img class="img-thumbnail" width="100px" src="../img/<?php echo $empleado['Foto']; ?>" alt="foto"></td>
              <td>
                  <form action="" method="post">
                      <input type="hidden" name="txtID" id="txtID" value="<?php echo $empleado['id']; ?>">
                      <input type="hidden" name="txtNombre" id="txtNombre" value="<?php echo $empleado['Nombre']; ?>">
                      <input type="hidden" name="txtApellidoP" id="txtApellidoP" value="<?php echo $empleado['ApellidoP']; ?>">
                      <input type="hidden" name="txtApellidoM" id="txtApellidoM" value="<?php echo $empleado['ApellidoM']; ?>">
                      <input type="hidden" name="txtCorreo" id="txtCorreo" value="<?php echo $empleado['Correo']; ?>">

                      <input type="submit" value="seleccionar" name="accion" class="btn btn-info">
                      <button value="btnEliminar" onClick="return Confirmar('Seguro que quieres eliminar al empleado???');" type="submit" name="accion" class="btn btn-danger">ELIMINAR</button>
                  </form>
              </td>
          </tr>
          <?php } ?>

      </table>
  </div>

<?php include 'footer.php'; ?>