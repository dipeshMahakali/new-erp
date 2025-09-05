function o(a,n){let e="";return n.forEach((t,r)=>{const l=r+1;e+=`
        #${a}_wrapper th:nth-child(${l}),
        #${a}_wrapper td:nth-child(${l}) { 
            width: ${t} !important; 
            min-width: ${t} !important; 
            max-width: ${t} !important; 
        }`}),e}function c(a={}){let n=`
    /* Common DataTable fixes */
    .dataTables_wrapper .dataTables_scrollHead table,
    .dataTables_wrapper .dataTables_scrollBody table {
        table-layout: fixed !important;
        width: 100% !important;
    }
    `;Object.keys(a).forEach(t=>{n+=o(t,a[t])});const e=document.createElement("style");e.textContent=n,document.head.appendChild(e)}export{c as i};
