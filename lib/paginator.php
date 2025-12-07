<?php
	class Paginator{
		
		var $base_url			= ''; // The page we are linking to
		var $total_rows			=  0; // Total number of items (database results)
		var $per_page			= 10; // Max number of items you want shown per page	
		var $cur_page			=  0;
		
		public function __construct($params = array()){
			if(count($params)>0){
				$this->init($params);
			}	
		}

		public function init($params = array()){
			if(count($params)>0){
				foreach($params as $key => $val){
					if(isset($this->$key)){
						$this->$key = $val;
					}
				}
			}
			return $this->total_rows;
		}

		public function createLinks() {
			$end = ceil($this->total_rows / $this->per_page);
		 
			$html = "<nav aria-label='Page navigation example'>";
			$html .= "<ul class='pagination justify-content-center'>";

			$prev_disabled = ($this->cur_page <= 1) ? ' disabled' : '';
			$html .= "<li class='page-item{$prev_disabled}'>
						<a class='page-link' href='".$this->base_url."&currentPage=".max(1, $this->cur_page - 1)."' aria-label='Previous'>
							<span aria-hidden='true'>&laquo;</span>
						</a>
					  </li>";
		 
			for ($i = 1; $i <= $end; $i++) {
				$active = ($this->cur_page == $i) ? ' active' : '';
				$html .= "<li class='page-item{$active}'>
							<a class='page-link' href='".$this->base_url."&currentPage=".$i."'>".$i."</a>
						  </li>";
			}
		 
			$next_disabled = ($this->cur_page >= $end) ? ' disabled' : '';
			$html .= "<li class='page-item{$next_disabled}'>
						<a class='page-link' href='".$this->base_url."&currentPage=".min($end, $this->cur_page + 1)."' aria-label='Next'>
							<span aria-hidden='true'>&raquo;</span>
						</a>
					  </li>";
			
			$html .= "</ul></nav>";
			return $html;
		}			
	}
?>