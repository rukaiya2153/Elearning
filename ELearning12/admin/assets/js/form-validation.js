// form-validation.js (improved)
// Shows clear red error messages and green success messages using Bootstrap feedback classes.
(function(){
  function createFeedback(el){
    // prefer existing invalid-feedback/valid-feedback elements
    var next = el.nextElementSibling;
    if(next && next.classList){
      if(next.classList.contains('invalid-feedback') || next.classList.contains('fv-feedback') || next.classList.contains('valid-feedback')) return next;
    }
    var div = document.createElement('div');
    div.className = 'fv-feedback invalid-feedback';
    div.style.display = 'none';
    el.parentNode.insertBefore(div, el.nextSibling);
    return div;
  }

  function showInvalid(el, msg){
    el.classList.remove('is-valid');
    el.classList.add('is-invalid');
    var fb = createFeedback(el);
    fb.textContent = msg || 'This field is required.';
    fb.classList.remove('valid-feedback','text-success');
    fb.classList.add('invalid-feedback','text-danger');
    fb.style.display = 'block';
  }

  function showValid(el, msg){
    el.classList.remove('is-invalid');
    el.classList.add('is-valid');
    var fb = createFeedback(el);
    fb.textContent = msg || 'Looks good.';
    fb.classList.remove('invalid-feedback','text-danger');
    fb.classList.add('valid-feedback','text-success');
    fb.style.display = 'block';
  }

  function clearState(el){
    el.classList.remove('is-invalid','is-valid');
    var fb = el.nextElementSibling;
    if(fb && fb.classList && fb.classList.contains('fv-feedback')) fb.style.display = 'none';
  }

  function isEmptyField(el){
    if(el.disabled) return false;
    var type = (el.type || '').toLowerCase();
    if(type === 'checkbox' || type === 'radio'){
      var form = el.form || document;
      var group = form.querySelectorAll('[name="'+el.name+'"]');
      if(!group || group.length===0) return true;
      for(var i=0;i<group.length;i++) if(group[i].checked) return false;
      return true;
    }
    if(el.tagName.toLowerCase() === 'select'){
      return !el.value || el.value === '';
    }
    if(el.tagName.toLowerCase() === 'textarea'){
      return !el.value || el.value.trim() === '';
    }
    return !el.value || el.value.trim() === '';
  }

  function validateEmail(val){
    // simple email regex
    return /^\S+@\S+\.\S+$/.test(val);
  }

  function validateField(el){
    if(el.hasAttribute('data-no-validate')) return true;
    if(el.getAttribute('data-validate') === 'false') return true;

    var name = (el.name||'').toLowerCase();
    var type = (el.type||'').toLowerCase();
    var required = el.hasAttribute('required') || el.classList.contains('required') || el.dataset.required === 'true';

    // determine rules from data attributes
    var minlength = el.getAttribute('data-minlength') ? parseInt(el.getAttribute('data-minlength'),10) : null;
    var pattern = el.getAttribute('data-pattern') || null;
    var customMsg = el.getAttribute('data-error') || null;

    // sensible defaults
    if(!minlength){
      if(type === 'password') minlength = 6;
      else if(name.indexOf('user') !== -1) minlength = 3;
    }

    // optional field
    if(!required){
      if(isEmptyField(el)){
        clearState(el);
        return true;
      }
    }

    // required check
    if(required && isEmptyField(el)){
      showInvalid(el, customMsg || 'This field is required.');
      return false;
    }

    // type-specific checks
    if(type === 'email' || name.indexOf('email') !== -1){
      if(!validateEmail(el.value || '')){
        showInvalid(el, customMsg || 'Please enter a valid email address.');
        return false;
      }
    }

    if(minlength && (el.value || '').length < minlength){
      showInvalid(el, customMsg || ('Please enter at least ' + minlength + ' characters.'));
      return false;
    }

    if(pattern){
      try{
        var re = new RegExp(pattern);
        if(!re.test(el.value || '')){
          showInvalid(el, customMsg || 'Invalid format.');
          return false;
        }
      }catch(e){
        // ignore invalid regex
      }
    }

    // passed all checks
    showValid(el);
    return true;
  }

  function bindForm(form){
    var fields = Array.prototype.slice.call(form.querySelectorAll('input,textarea,select'));

    fields.forEach(function(f){
      var evt = (f.tagName.toLowerCase()==='select') ? 'change' : 'input';
      f.addEventListener(evt, function(){ validateField(f); });
    });

    form.addEventListener('submit', function(e){
      var valid = true;
      fields.forEach(function(f){
        if(f.type === 'submit' || f.type === 'button' || f.type === 'reset') return;
        var ok = validateField(f);
        if(!ok) valid = false;
      });
      if(!valid){
        e.preventDefault();
        e.stopPropagation();
        var first = form.querySelector('.is-invalid');
        if(first) first.focus();
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    var forms = Array.prototype.slice.call(document.querySelectorAll('form'));
    forms.forEach(function(f){ bindForm(f); });
  });

})();
