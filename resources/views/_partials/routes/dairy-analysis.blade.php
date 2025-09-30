<script>
    const dairyAnalysisCreate  = "{{ route('dairy-analysis.create') }}";   
    const dairyAnalysisStore   = "{{ route('dairy-analysis.store') }}";
    const dairyAnalysisView    = (uuid) => "{{ route('dairy-analysis.show', ':uuid') }}".replace(':uuid', uuid);    
    const dairyAnalysisEdit    = (uuid) => "{{ route('dairy-analysis.edit', ':uuid') }}".replace(':uuid', uuid); 
    const dairyAnalysisUpdate  = (uuid) => "{{ route('dairy-analysis.update', ':uuid') }}".replace(':uuid', uuid);
    const dairyAnalysisDestroy = (uuid) => "{{ route('dairy-analysis.destroy', ':uuid') }}".replace(':uuid', uuid);
    const dairyAnalysisRestore = (uuid) => "{{ route('dairy-analysis.restore', ':uuid') }}".replace(':uuid', uuid);
    const dairyAnalysisList    = "{{ route('dairy-analysis.list') }}";   
    // Print and Export
    const dairyAnalysisPrint   = "{{ route('dairy-analysis.print') }}";   
    const dairyAnalysisExportExcel   = "{{ route('dairy-analysis.export.excel') }}"; 
</script>