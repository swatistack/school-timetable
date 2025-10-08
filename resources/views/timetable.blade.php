
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School Timetable</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;700&display=swap" rel="stylesheet">
  <style>body {
	font-family: 'Nunito', sans-serif;
	background: #efe6db;
	padding: 24px
}

.container {
	max-width: 1200px;
	margin: 0 auto
}

h1 {
	text-align: center;
	font-size: 42px;
	margin-bottom: 20px;
	color: #3a2c6b
}

table {
	width: 100%;
	border-collapse: collapse;
	background: #f7efe6;
	box-shadow: 0 0 10px rgba(0, 0, 0, 0.1)
}

th,
td {
	border: 2px solid #555;
	padding: 14px;
	text-align: center;
	font-size: 16px
}

th {
	background: #d6c5ff;
	font-weight: 700;
	color: #3a2c6b
}

.controls {
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
	margin: 20px 0
}

.controls label {
	display: flex;
	flex-direction: column;
	font-weight: 600;
	color: #3a2c6b
}

.controls select,
.controls input {
	padding: 8px;
	border-radius: 6px;
	border: 1px solid #aaa
}

.btn {
	padding: 8px 14px;
	border: none;
	border-radius: 6px;
	cursor: pointer;
	font-weight: 600
}

.btn-primary {
	background: #6b46c1;
	color: #fff
}

.btn-danger {
	background: #c14b4b;
	color: #fff
}

.message {
	margin-top: 10px;
	height: 20px;
	font-weight: 600
}

.small {
	font-size: 13px;
	color: #444
}

td div.subject {
	font-weight: 700;
	color: #3a2c6b
}

@media(max-width:800px) {

	th,
	td {
		font-size: 13px;
		padding: 6px
	}
}

</style>
</head>
<body>
  <div class="container">
    <h1>The Garden School - Grade 1 Timetable</h1>

    <div class="controls">
      <label>Grade
        <select id="gradeSelect">
          <option value="Grade 1">Grade 1</option>
        </select>
      </label>

      <label>Day
        <select id="daySelect">
          @foreach ($days as $d)
            <option value="{{ $d }}">{{ $d }}</option>
          @endforeach
        </select>
      </label>

      <label>Period
        <select id="periodSelect">
          @foreach ($periods as $p)
            <option value="{{ $p }}">{{ $p }}</option>
          @endforeach
        </select>
      </label>

      <label>Subject
        <select id="subjectSelect">
          @foreach ($subjects as $s)
            <option value="{{ $s }}">{{ $s }}</option>
          @endforeach
        </select>
      </label>

      <label>Teacher
        <input type="text" id="teacherInput" placeholder="Teacher name">
      </label>

      <button class="btn btn-primary" id="saveBtn">Save / Update</button>
      <button class="btn" id="clearBtn">Clear</button>
    </div>

    <div id="message" class="message"></div>

    <div id="timetableWrap"></div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
  $.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});

  function showMessage(msg,type='success'){
    $('#message').text(msg).css('color',type==='success'?'green':'red');
    setTimeout(()=>$('#message').text(''),2500);
  }

  function fetchTimetable(){
    $.get("{{ route('timetable.fetch') }}",function(res){
      if(res.success){renderTable(res.data);}else{showMessage('Failed to load','error');}
    });
  }

  // ✅ Corrected renderTable
  function renderTable(rows){
    const days=@json($days);
    const periods=@json($periods);
    const map={};days.forEach(d=>map[d]={});
    rows.forEach(r=>{if(map[r.day])map[r.day][r.period]=r;});

    let html='<table>';
    html+='<thead><tr><th></th>'+periods.map(p=>`<th>${p}</th>`).join('')+'</tr></thead><tbody>';
    days.forEach(d=>{
      html+=`<tr><th>${d}</th>`;
      periods.forEach(p=>{
        const c=map[d][p];
        if(c){
          html+=`<td data-id="${c.id}" data-day="${d}" data-period="${p}">
                    <div class='subject'>${c.subject}</div>
                    <div class='small teacher'>${c.teacher_name||''}</div>
                    <div style='margin-top:6px'>
                      <button class='btn btn-primary btn-edit' data-id='${c.id}'>Edit</button>
                      <button class='btn btn-danger btn-delete' data-id='${c.id}'>Delete</button>
                    </div>
                  </td>`;
        } else {
          html+=`<td data-day='${d}' data-period='${p}'></td>`;
        }
      });
      html+='</tr>';
    });
    html+='</tbody></table>';

    // Add the breaks below the table
    html+=`
      <div style="margin-top:16px; font-weight:600; color:#3a2c6b; text-align:left; font-size:15px;">
        Snack Break: 10:45 – 11:10<br>
        Lunch: 12:30 – 01:10<br>
        Break: 2:30 – 2:35
      </div>
    `;

    $('#timetableWrap').html(html);
  }

  $(document).on('click','#timetableWrap td:not([data-id])',function(){
    $('#daySelect').val($(this).data('day'));
    $('#periodSelect').val($(this).data('period'));
  });

  $(document).on('click','.btn-edit',function(){
    const td=$(this).closest('td');
    $('#daySelect').val(td.data('day'));
    $('#periodSelect').val(td.data('period'));
    $('#subjectSelect').val(td.find('.subject').text());
    $('#teacherInput').val(td.find('.teacher').text());
    $('#saveBtn').data('id',$(this).data('id'));
  });

  $(document).on('click','.btn-delete',function(){
    if(!confirm('Delete this slot?'))return;
    const id=$(this).data('id');
    $.ajax({url:'/timetable/delete/'+id,type:'DELETE',success:function(res){
      if(res.success){showMessage('Deleted');fetchTimetable();}
    }});
  });

  $('#saveBtn').on('click',function(){
    const payload={
      grade:$('#gradeSelect').val(),
      day:$('#daySelect').val(),
      period:$('#periodSelect').val(),
      subject:$('#subjectSelect').val(),
      teacher_name:$('#teacherInput').val()
    };
    $.post("{{ route('timetable.store') }}",payload,function(res){
      if(res.success){showMessage('Saved');fetchTimetable();$('#saveBtn').removeData('id');}
    }).fail(()=>showMessage('Error','error'));
  });

  $('#clearBtn').on('click',()=>{$('#teacherInput').val('');$('#subjectSelect').prop('selectedIndex',0);});

  fetchTimetable();
});
</script>

  
  </script>
</body>
</html>

