<?php

array_push($job_strings,'sendEmailToMemberonExpiry');

function sendEmailToMemberonExpiry()
{
    $db = $GLOBALS['db'];

	 
	 $leadArray = array();
		$readsql= "
			Select n.id as note_id, cc.id_c as contact_id from notes n inner join notes_cstm nc on n.id  = nc.id_c
			INNER JOIN mem_membership_notes_1_c  mmn ON n.id = mmn.mem_membership_notes_1notes_idb
			INNER JOIN mem_membership mm ON mm.id = mmn.mem_membership_notes_1mem_membership_ida
			INNER JOIN mem_membership_contacts_c mmc ON mm.id  = mmc.mem_membership_contactsmem_membership_ida
			INNER JOIN contacts_cstm cc ON mmc.mem_membership_contactscontacts_idb = cc.id_c
			where nc.note_status_c = 'Active' and nc.signing_status_c = 'Expired' and n.deleted = 0 and mmn.deleted = 0 and mmc.deleted = 0 
			and cc.relationship_code_c = 'Membr' ";
		$res = $db->query($readsql);
		
		while($row = $res->fetch_assoc())
		{
		
				
			$contactBean = BeanFactory::retrieveBean('Contacts',$row['contact_id']);
			if($contactBean->expiry_email_sent_c != 0 ){
				$contactBean->expiry_email_sent_c = 1;			
				$contactBean->save();
			}
		}
    return true;
}
