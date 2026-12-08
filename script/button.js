var modalConfirm = function(callback){
  
    $("#btn-confirm").on("click", function(){
      $("#mi-modal").modal('show');
    });
  
    $("#modal-btn-si").on("click", function(){
      $("#mi-modal").modal('show');
    });
    
    $("#modal-btn-no").on("click", function(){
      $("#mi-modal").modal('show');
    });
  };
  
  modalConfirm(function(confirm){
    if(confirm){
      //Acciones si el usuario confirma
      $("#confirm-You").modal('show');
    }else{
      //Acciones si el usuario no confirma
      $("#confirm_Web").modal('show');
    }
  });

