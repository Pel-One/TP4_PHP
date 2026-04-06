<div id="modalSuppression" class="modal fade" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmation de suppression</h5>
      </div>
      <div class="modal-body">
        <p>Voulez vous supprimer cette nationalité ?</p>
      </div>
      <div class="modal-footer">
        <a href="" class="btn btn-primary" id="btnSuppr">Supprimer</a>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Ne pas supprimer</button>
      </div>
    </div>
  </div>
</div>
<footer class="container">
  <p>&copy; TP 3 Rolland 2018-2019</p>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript">


    $("a[data-suppression]").click(function(){
        var lien = $(this).attr("data-suppression"); // on récupère le lien du bouton "poubelle"
        var message = $(this).attr("data-message"); 
        $("#btnSuppr").attr("href",lien); 
        $(".modal-body").text(message); 
    });



</script>
</body>
</html>
