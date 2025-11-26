<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Staff Performance Review — Demo</title>
  <style>
    :root{--bg:#0f1724;--card:#0b1220;--muted:#99a3b3;--accent:#2563eb;--accent-2:#06b6d4;--glass: rgba(255,255,255,0.04)}
    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:Inter,ui-sans-serif,system-ui,Segoe UI,Roboto,'Helvetica Neue',Arial;color:#e6eef6;background:linear-gradient(180deg,#071126 0%, #081726 100%);}
    .wrap{max-width:1100px;margin:28px auto;padding:20px}
    header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
    header h1{font-size:20px;margin:0;color:#eaf2ff}
    .controls{display:flex;gap:8px;align-items:center}
    button, .btn{background:linear-gradient(90deg,var(--accent),#4f46e5);border:0;color:white;padding:8px 12px;border-radius:8px;cursor:pointer}
    .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted)}
    main{display:grid;grid-template-columns:320px 1fr;gap:18px}
    .panel{background:var(--card);padding:14px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.5)}
    .sidebar .section{margin-bottom:12px}
    .small{font-size:13px;color:var(--muted)}

    /* employee card */
    .employee{display:flex;gap:12px;align-items:center;padding:10px;border-radius:10px;background:linear-gradient(180deg, rgba(255,255,255,0.02), transparent);margin-bottom:8px}
    .avatar{width:44px;height:44px;border-radius:10px;background:linear-gradient(180deg,#1f2937,#111827);display:grid;place-items:center;color:#fff;font-weight:600}
    .emp-meta{flex:1}
    .emp-meta b{display:block}

    /* main content */
    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    .search{padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit}
    table{width:100%;border-collapse:collapse;font-size:14px}
    th,td{padding:10px;text-align:left;border-bottom:1px dashed rgba(255,255,255,0.03)}
    th{font-size:13px;color:var(--muted)}
    .pill{display:inline-block;padding:6px 8px;border-radius:20px;background:var(--glass);font-size:13px}
    .rating{font-weight:700}

    /* modal */
    .modal-backdrop{position:fixed;inset:0;background:rgba(2,6,23,0.6);display:none;align-items:center;justify-content:center;padding:20px}
    .modal{width:100%;max-width:720px;background:#061122;border-radius:12px;padding:18px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    label{font-size:13px;color:var(--muted);display:block;margin-bottom:6px}
    input,select,textarea{width:100%;padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit}
    textarea{min-height:80px}

    /* responsive */
    @media (max-width:900px){main{grid-template-columns:1fr} .sidebar{order:2}}
    footer{margin-top:18px;color:var(--muted);font-size:13px}

    /* small utilities */
    .muted{color:var(--muted)}
    .flex{display:flex;gap:8px;align-items:center}
    .right{margin-left:auto}
    .danger{background:transparent;color:#ff7b7b;border:1px solid rgba(255,123,123,0.08)}
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <h1>Staff Performance Review — Demo (HTML/CSS/JS)</h1>
      <div class="controls">
        <button id="btnAddReview">+ New Review</button>
        <button class="btn-ghost" id="btnSeed">Load demo data</button>
      </div>
    </header>

    <main>
      <aside class="sidebar">
        <div class="panel">
          <div class="section">
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:56px;height:56px;border-radius:10px;background:linear-gradient(90deg,#2563eb,#06b6d4);color:white;display:grid;place-items:center;font-weight:700">V</div>
              <div>
                <div style="font-weight:700;color:#fff">Varsha (Admin)</div>
                <div class="small">Organization: Example Corp</div>
              </div>
            </div>
          </div>

          <div class="section">
            <div class="small" style="margin-bottom:8px">Filters</div>
            <select id="filterDept"><option value="">All departments</option><option>Engineering</option><option>Sales</option><option>HR</option></select>
          </div>

          <div class="section">
            <div class="small" style="margin-bottom:8px">Quick Actions</div>
            <div class="flex" style="flex-direction:column">
              <button id="btnExport">Export CSV</button>
              <button id="btnClear" class="danger">Clear all data</button>
            </div>
          </div>
        </div>

        <div class="panel" style="margin-top:12px">
          <div class="small" style="margin-bottom:8px">Employees</div>
          <div id="employeeList"></div>
        </div>
      </aside>

      <section>
        <div class="panel">
          <div class="toolbar">
            <input class="search" id="q" placeholder="Search by employee or comments..." />
            <div class="small muted">Total reviews: <span id="total">0</span></div>
          </div>

          <table id="reviewsTable">
            <thead>
              <tr><th>Employee</th><th>Department</th><th>Reviewer</th><th>Rating</th><th>Comments</th><th>Date</th><th></th></tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <footer>
          <div class="small muted">This is a demo single-file app. Data is stored in your browser (localStorage). Save the file as <code>review.html</code> and open it to run.</div>
        </footer>
      </section>
    </main>
  </div>

  <!-- modal -->
  <div class="modal-backdrop" id="modal">
    <div class="modal" role="dialog" aria-modal="true">
      <h3 id="modalTitle">New Review</h3>
      <form id="form">
        <div class="form-grid">
          <div>
            <label>Employee name</label>
            <input id="employeeName" required />
          </div>
          <div>
            <label>Department</label>
            <select id="employeeDept"><option>Engineering</option><option>Sales</option><option>HR</option></select>
          </div>
          <div>
            <label>Reviewer</label>
            <input id="reviewerName" placeholder="Manager name" required />
          </div>
          <div>
            <label>Rating (1-5)</label>
            <select id="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select>
          </div>
          <div style="grid-column:1/3">
            <label>Comments</label>
            <textarea id="comments"></textarea>
          </div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
          <button type="button" class="btn-ghost" id="btnCancel">Cancel</button>
          <button class="btn" type="submit">Save Review</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Simple single-file staff performance review app using localStorage
    const LS_KEY = 'spr_reviews_v1'
    const employeesKey = 'spr_employees_v1'

    // DOM
    const modal = document.getElementById('modal')
    const btnAddReview = document.getElementById('btnAddReview')
    const btnSeed = document.getElementById('btnSeed')
    const btnCancel = document.getElementById('btnCancel')
    const form = document.getElementById('form')
    const reviewsTable = document.querySelector('#reviewsTable tbody')
    const total = document.getElementById('total')
    const q = document.getElementById('q')
    const filterDept = document.getElementById('filterDept')
    const employeeList = document.getElementById('employeeList')
    const btnExport = document.getElementById('btnExport')
    const btnClear = document.getElementById('btnClear')

    // helpers
    function uid(){return Date.now().toString(36)+Math.random().toString(36).slice(2,7)}
    function read(){return JSON.parse(localStorage.getItem(LS_KEY) || '[]')}
    function write(data){localStorage.setItem(LS_KEY, JSON.stringify(data))}
    function readEmployees(){return JSON.parse(localStorage.getItem(employeesKey) || '[]')}
    function writeEmployees(data){localStorage.setItem(employeesKey, JSON.stringify(data))}

    // render
    function render(){
      const term = q.value.trim().toLowerCase()
      const deptFilter = filterDept.value
      const reviews = read()
      const emps = readEmployees()

      // build employee list
      employeeList.innerHTML = ''
      emps.forEach(e=>{
        const div = document.createElement('div')
        div.className = 'employee'
        div.innerHTML = `<div class="avatar">${(e.name||'U').charAt(0).toUpperCase()}</div>
          <div class="emp-meta"><b>${e.name}</b><div class="small">${e.department}</div></div>
          <div class="small muted right">${e.reviews||0}</div>`
        employeeList.appendChild(div)
      })

      // build reviews table
      reviewsTable.innerHTML = ''
      let count=0
      reviews.slice().reverse().forEach(r=>{
        if(deptFilter && r.department !== deptFilter) return
        if(term){
          const hay = (r.employee + ' ' + r.comments + ' ' + r.reviewer).toLowerCase()
          if(!hay.includes(term)) return
        }
        count++
        const tr = document.createElement('tr')
        tr.innerHTML = `<td><strong>${r.employee}</strong><div class="small muted">${r.position||''}</div></td>
          <td>${r.department}</td>
          <td>${r.reviewer}</td>
          <td class="rating">${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</td>
          <td>${r.comments ? (r.comments.length>90 ? r.comments.slice(0,90)+'...' : r.comments) : ''}</td>
          <td class="small muted">${new Date(r.date).toLocaleDateString()}</td>
          <td style="text-align:right"><button data-id="${r.id}" class="btn-ghost">Edit</button> <button data-iddel="${r.id}" class="danger btn-ghost">Delete</button></td>`
        reviewsTable.appendChild(tr)
      })
      total.textContent = count

      // attach edit/delete handlers
      document.querySelectorAll('[data-id]').forEach(btn=>btn.addEventListener('click', e=>{
        const id = e.currentTarget.dataset.id
        openEdit(id)
      }))
      document.querySelectorAll('[data-iddel]').forEach(btn=>btn.addEventListener('click', e=>{
        const id = e.currentTarget.dataset.iddel
        if(confirm('Delete this review?')){
          const list = read().filter(x=>x.id!==id)
          write(list); rebuildEmployees(); render()
        }
      }))
    }

    function openModal(){ modal.style.display = 'flex' }
    function closeModal(){ modal.style.display = 'none'; form.reset(); document.getElementById('modalTitle').textContent='New Review' }

    function openEdit(id){
      const item = read().find(r=>r.id===id)
      if(!item) return
      document.getElementById('modalTitle').textContent='Edit Review'
      document.getElementById('employeeName').value = item.employee
      document.getElementById('employeeDept').value = item.department
      document.getElementById('reviewerName').value = item.reviewer
      document.getElementById('rating').value = item.rating
      document.getElementById('comments').value = item.comments
      // mark form with editing id
      form.dataset.edit = id
      openModal()
    }

    function rebuildEmployees(){
      const reviews = read()
      const map = {}
      reviews.forEach(r=>{
        const key = r.employee+'|'+r.department
        if(!map[key]) map[key] = {name:r.employee,department:r.department,reviews:0}
        map[key].reviews++
      })
      const arr = Object.values(map)
      writeEmployees(arr)
    }

    // form submit
    form.addEventListener('submit', e=>{
      e.preventDefault()
      const data = read()
      const payload = {
        id: form.dataset.edit || uid(),
        employee: document.getElementById('employeeName').value.trim(),
        department: document.getElementById('employeeDept').value,
        reviewer: document.getElementById('reviewerName').value.trim(),
        rating: parseInt(document.getElementById('rating').value,10),
        comments: document.getElementById('comments').value.trim(),
        date: new Date().toISOString()
      }
      if(form.dataset.edit){
        const idx = data.findIndex(x=>x.id===form.dataset.edit)
        if(idx!==-1) data[idx] = payload
        delete form.dataset.edit
      } else data.push(payload)
      write(data)
      rebuildEmployees()
      render()
      closeModal()
    })

    btnAddReview.addEventListener('click', ()=>{ openModal() })
    btnCancel.addEventListener('click', ()=>{ closeModal() })
    q.addEventListener('input', ()=>{ render() })
    filterDept.addEventListener('change', ()=>{ render() })

    btnSeed.addEventListener('click', ()=>{
      const demo = [
        {id:uid(),employee:'Aisha Khan',department:'Engineering',reviewer:'Rahul',rating:5,comments:'Great ownership and delivery',date:new Date().toISOString()},
        {id:uid(),employee:'Ramesh Kumar',department:'Sales',reviewer:'Neha',rating:4,comments:'Consistent performer, needs small improvements in pipeline follow-up',date:new Date().toISOString()},
        {id:uid(),employee:'Sonal Patel',department:'HR',reviewer:'Varsha',rating:5,comments:'Excellent in people ops and policy execution',date:new Date().toISOString()}
      ]
      write(demo)
      rebuildEmployees()
      render()
    })

    btnExport.addEventListener('click', ()=>{
      const data = read()
      if(!data.length) return alert('No reviews to export')
      const csv = [ ['Employee','Department','Reviewer','Rating','Comments','Date'] , ...data.map(r=>[r.employee,r.department,r.reviewer,r.rating, '"'+(r.comments||'')+'"', r.date]) ].map(r=>r.join(',')).join('\n')
      const blob = new Blob([csv], {type:'text/csv'})
      const url = URL.createObjectURL(blob)
      const a = document.createElement('a'); a.href=url; a.download='reviews.csv'; a.click(); URL.revokeObjectURL(url)
    })

    btnClear.addEventListener('click', ()=>{
      if(confirm('Remove all saved reviews and employees?')){ localStorage.removeItem(LS_KEY); localStorage.removeItem(employeesKey); render() }
    })

    // init
    (function init(){
      if(!localStorage.getItem(LS_KEY)) {
        write([])
        writeEmployees([])
      }
      rebuildEmployees()
      render()
    })()

    // close modal on backdrop click
    modal.addEventListener('click', e=>{ if(e.target===modal) closeModal() })
  </script>
</body>
</html>
