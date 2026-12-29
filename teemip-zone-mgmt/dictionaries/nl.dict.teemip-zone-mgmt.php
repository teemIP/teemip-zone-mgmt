<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//
// Class extensions for IPConfig
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPConfig/Attribute:ip_update_dns_records' => 'DNS-records automatisch bijwerken',
	'Class:IPConfig/Attribute:ip_update_dns_records+' => 'Resource records die aan een IP-adres gekoppeld zijn automatisch aanmaken, wijzigen of verwijderen',
	'Class:IPConfig/Attribute:ip_update_dns_records/Value:yes' => 'Ja',
	'Class:IPConfig/Attribute:ip_update_dns_records/Value:no' => 'Nee',
	'Class:IPConfig/Attribute:remove_rr_on_ip_obsolete' => 'DNS-records van verouderde IP\'s verwijderen',
	'Class:IPConfig/Attribute:remove_rr_on_ip_obsolete+' => 'Resource records verwijderen die gekoppeld zijn aan IP-adressen die verouderd raken',
	'Class:IPConfig/Attribute:remove_rr_on_ip_obsolete/Value:yes' => 'Ja',
	'Class:IPConfig/Attribute:remove_rr_on_ip_obsolete/Value:no' => 'Nee',
    'Class:IPConfig/Attribute:serial_update_method' => 'Methode voor bijwerken serienummer',
    'Class:IPConfig/Attribute:serial_update_method+' => 'Methode die gebruikt wordt om het serienummer van een zone bij te werken',
    'Class:IPConfig/Attribute:serial_update_method/Value:increment_by_one' => 'Met één verhogen',
    'Class:IPConfig/Attribute:serial_update_method/Value:set_date' => 'Datum in ISO 8601-basisformaat, gevolgd door een tweecijferige teller',
    'Class:IPConfig/Attribute:serial_update_method/Value:set_ux_time' => 'Datum uitgedrukt als het aantal seconden sinds de UNIX-epoch',
    'Class:IPConfig/Attribute:serial_update_method/Value:managed_remotely' => 'Het serienummer wordt extern beheerd, buiten de applicatie',
));

//
// Class extensions for IPAddress
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPAddress/Attribute:view_id' => 'DNS-view',
	'Class:IPAddress/Attribute:view_id+' => 'DNS-view van waaruit het IP-adres wordt geresolved',
	'Class:IPAddress/Attribute:view_name' => 'Naam view',
	'Class:IPAddress/Attribute:view_name+' => '',
	'Class:IPAddress/Tab:rrecords_list' => 'DNS-records',
	'Class:IPAddress/Tab:rrecords_list+' => 'Lijst van alle DNS-resource records die aan het IP-adres gekoppeld zijn.',
	'Class:IPAddress/Tab:ptrrecords_list' => 'PTR-records gekoppeld aan het IP-adres',
	'Class:IPAddress/Tab:ptrrecords_list_empty' => 'Er zijn geen PTR-records gekoppeld aan dit IP-adres',
	'Class:IPAddress/Tab:arecords_list' => 'A-records gekoppeld aan het IP-adres',
	'Class:IPAddress/Tab:arecords_list_empty' => 'Er zijn geen A-records gekoppeld aan dit IP-adres',
	'Class:IPAddress/Tab:aaaarecords_list' => 'AAAA-records gekoppeld aan het IP-adres',
	'Class:IPAddress/Tab:aaaarecords_list_empty' => 'Er zijn geen AAAA-records gekoppeld aan dit IP-adres',
	'Class:IPAddress/Tab:cnamerecords_list' => 'CNAME-records gekoppeld aan het IP-adres',
	'Class:IPAddress/Tab:cnamerecords_list_empty' => 'Er zijn geen CNAME-records gekoppeld aan dit IP-adres',
));

//
// Class extensions for IPSubnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPSubnet/Tab:rrecords_list' => 'DNS-records',
	'Class:IPSubnet/Tab:rrecords_list+' => 'Lijst van alle DNS-resource records die aan het subnet gekoppeld zijn.',
	'Class:IPSubnet/Tab:ptrrecords_list' => 'PTR-records gekoppeld aan het subnet',
	'Class:IPSubnet/Tab:ptrrecords_list_empty' => 'Er zijn geen PTR-records gekoppeld aan dit subnet',
	'Class:IPSubnet/Tab:arecords_list' => 'A-records gekoppeld aan het subnet',
	'Class:IPSubnet/Tab:arecords_list_empty' => 'Er zijn geen A-records gekoppeld aan dit subnet',
	'Class:IPSubnet/Tab:aaaarecords_list' => 'AAAA-records gekoppeld aan het subnet',
	'Class:IPSubnet/Tab:aaaarecords_list_empty' => 'Er zijn geen AAAA-records gekoppeld aan dit subnet',
	'Class:IPSubnet/Tab:cnamerecords_list' => 'CNAME-records gekoppeld aan het subnet',
	'Class:IPSubnet/Tab:cnamerecords_list_empty' => 'Er zijn geen CNAME-records gekoppeld aan dit subnet',
));

//
// Class: View
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:View' => 'View',
	'Class:View+' => 'DNS-view',
	'Class:View/Attribute:org_id' => 'Organisatie',
	'Class:View/Attribute:org_id+' => 'Organisatie waartoe de view behoort',
	'Class:View/Attribute:org_name' => 'Naam organisatie',
	'Class:View/Attribute:org_name+' => '',
	'Class:View/Attribute:name' => 'Naam',
	'Class:View/Attribute:name+' => '',
	'Class:View/Attribute:description' => 'Omschrijving',
	'Class:View/Attribute:description+' => '',
	'Class:View/Attribute:zones_list' => 'Zones',
	'Class:View/Attribute:zones_list+' => 'Alle zones in de view',
));

//
// Class: Zone
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Zone' => 'Zone',
	'Class:Zone+' => 'DNS-zone',
	'Class:Zone/Name' => '%1$s',
	'Class:Zone:baseinfo' => 'Algemene informatie',
	'Class:Zone:soainfo' => 'Start of Authority',
	'Class:Zone/Attribute:view_id' => 'View',
	'Class:Zone/Attribute:view_id+' => 'View waartoe de zone behoort',
	'Class:Zone/Attribute:mapping' => 'Type resolutie',
	'Class:Zone/Attribute:mapping+' => 'Type resolutie dat de zone biedt: forward, reverse voor IPv4-adressen of reverse voor IPv6-adressen',
	'Class:Zone/Attribute:mapping/Value:direct' => 'Forward',
	'Class:Zone/Attribute:mapping/Value:direct+' => 'Forward resolutie',
	'Class:Zone/Attribute:mapping/Value:ipv4reverse' => 'IPv4-reverse',
	'Class:Zone/Attribute:mapping/Value:ipv4reverse+' => 'Reverse resolutie voor IPv4-adressen: van IPv4 naar naam',
	'Class:Zone/Attribute:mapping/Value:ipv6reverse' => 'IPv6-reverse',
	'Class:Zone/Attribute:mapping/Value:ipv6reverse+' => 'Reverse resolutie voor IPv6-adressen: van IPv6 naar naam',
	'Class:Zone/Attribute:name' => 'Zonenaam',
	'Class:Zone/Attribute:name+' => '',
	'Class:Zone/Attribute:comment' => 'Commentaar',
	'Class:Zone/Attribute:comment+' => '',
	'Class:Zone/Attribute:requestor_id' => 'Aanvrager',
	'Class:Zone/Attribute:requestor_id+' => 'Persoon die het aanmaken of wijzigen van de zone heeft aangevraagd',
	'Class:Zone/Attribute:requestor_name' => 'Naam aanvrager',
	'Class:Zone/Attribute:requestor_name+' => '',
	'Class:Zone/Attribute:ttl' => 'TTL',
	'Class:Zone/Attribute:ttl+' => 'Time To Live',
	'Class:Zone/Attribute:sourcedname' => 'Masterserver',
	'Class:Zone/Attribute:sourcedname+' => '',
	'Class:Zone/Attribute:mbox' => 'Hostmaster-mailbox',
	'Class:Zone/Attribute:mbox+' => '',
    'Class:Zone/Attribute:serial_update_method' => 'Methode voor bijwerken serienummer',
    'Class:Zone/Attribute:serial_update_method+' => 'Methode die gebruikt wordt om het serienummer van de zone bij te werken',
    'Class:Zone/Attribute:serial_update_method/Value:increment_by_one' => 'Met één verhogen',
    'Class:Zone/Attribute:serial_update_method/Value:set_date' => 'Datum in ISO 8601-basisformaat, gevolgd door een tweecijferige teller',
    'Class:Zone/Attribute:serial_update_method/Value:set_ux_time' => 'Datum uitgedrukt als het aantal seconden sinds de UNIX-epoch',
    'Class:Zone/Attribute:serial_update_method/Value:managed_remotely' => 'Het serienummer wordt extern beheerd, buiten de applicatie',
    'Class:Zone/Attribute:serial_update_method/Value:use_global_config' => 'Volgen wat is vastgelegd in de globale IP-instellingen van de organisatie',
	'Class:Zone/Attribute:serial' => 'Serienummer',
	'Class:Zone/Attribute:serial+' => '',
	'Class:Zone/Attribute:refresh' => 'Vernieuwen',
	'Class:Zone/Attribute:refresh+' => '',
	'Class:Zone/Attribute:retry' => 'Opnieuw proberen',
	'Class:Zone/Attribute:retry+' => '',
	'Class:Zone/Attribute:expire' => 'Verlopen',
	'Class:Zone/Attribute:expire+' => '',
	'Class:Zone/Attribute:minimum' => 'Minimum',
	'Class:Zone/Attribute:minimum+' => '',
    'Class:Zone/Attribute:file_format' => 'Bestandsformaat',
    'Class:Zone/Attribute:file_format+' => 'Formaat van het gegevensbestand dat de volledige zone definieert',
    'Class:Zone/Attribute:file_format/Value:bind' => 'BIND',
	'Class:Zone/Attribute:functionalcis_list' => 'Gezaghebbende servers',
	'Class:Zone/Attribute:functionalcis_list+' => 'Gezaghebbende servers die de zone beheren',
	'Class:Zone/Tab:nsrecords_list' => 'NS-records',
	'Class:Zone/Tab:nsrecords_list+' => 'Lijst van alle NS-records van de zone',
	'Class:Zone/Tab:arecords_list' => 'A-records',
	'Class:Zone/Tab:arecords_list+' => 'Lijst van alle A-records van de zone',
	'Class:Zone/Tab:aaaarecords_list' => 'AAAA-records',
	'Class:Zone/Tab:aaaarecords_list+' => 'Lijst van alle AAAA-records van de zone',
	'Class:Zone/Tab:cnamerecords_list' => 'CNAME-records',
	'Class:Zone/Tab:cnamerecords_list+' => 'Lijst van alle CNAME-records van de zone',
	'Class:Zone/Tab:ptrrecords_list' => 'PTR-records',
	'Class:Zone/Tab:ptrrecords_list+' => 'Lijst van alle PTR-records van de zone',
	'Class:Zone/Tab:otherrecords_list' => 'Overige records',
	'Class:Zone/Tab:otherrecords_list+' => 'Lijst van alle overige records van de zone',
	'Class:Zone/Tab:records_list' => 'Lijst van alle %1$s-records van de zone',
	'Class:Zone/Tab:records_list_empty' => 'Er zijn geen %1$s-records in de zone',
	'Class:Zone/DataFile:NSRecord' => '
;
; Naamservers
;',
	'Class:Zone/DataFile:ARecord' => '
;
; IPv4-adressen voor de canonieke namen
;',
	'Class:Zone/DataFile:AAAARecord' => '
;
; IPv6-adressen voor de canonieke namen
;',
	'Class:Zone/DataFile:CAARecord' => '
;
; Certification Authority Authorization
;',
	'Class:Zone/DataFile:CNAMERecord' => '
;
; Aliassen
;',
	'Class:Zone/DataFile:DSRecord' => '
;
; Delegation Signers
;',
	'Class:Zone/DataFile:GenericRecord' => '
;
; Overige records
;',
	'Class:Zone/DataFile:MXRecord' => '
;
; Mailservers
;',
	'Class:Zone/DataFile:OPENPGPKEYRecord' => '
;
; Publieke OpenPGP-sleutels
;',
	'Class:Zone/DataFile:PTRRecord' => '
;
; Adressen die naar canonieke namen verwijzen
;',
	'Class:Zone/DataFile:SRVRecord' => '
;
; Lokaliseren van services
;',
	'Class:Zone/DataFile:SSHFPRecord' => '
;
; Vingerafdrukken van publieke SSH-sleutels
;',
	'Class:Zone/DataFile:TLSARecord' => '
;
; TLSA-certificaatkoppelingen
;',
	'Class:Zone/DataFile:TXTRecord' => '
;
; Tekst
;',
	'Class:Zone/DataFile:records_in_alphaorder' => '
;
; Overige records in alfabetische volgorde
;',
));

//
// Class: lnkFunctionalCIToZone
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkFunctionalCIToZone' => 'Koppeling Functioneel CI / Zone',
	'Class:lnkFunctionalCIToZone+' => '',
	'Class:lnkFunctionalCIToZone/Name' => '%1$s / %2$s',
	'Class:lnkFunctionalCIToZone/Attribute:functionalci_id' => 'DNS-server',
	'Class:lnkFunctionalCIToZone/Attribute:functionalci_id+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:functionalci_name' => 'Naam DNS-server',
	'Class:lnkFunctionalCIToZone/Attribute:functionalci_name+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:zone_id' => 'Zone',
	'Class:lnkFunctionalCIToZone/Attribute:zone_id+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:zone_name' => 'Zonenaam',
	'Class:lnkFunctionalCIToZone/Attribute:zone_name+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:authority' => 'Autoriteit',
	'Class:lnkFunctionalCIToZone/Attribute:authority+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:master' => 'Master',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:master+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:slave' => 'Slave',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:slave+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:hidden_master' => 'Verborgen master',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:hidden_mastermaster+' => '',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:hidden_slave' => 'Verborgen slave',
	'Class:lnkFunctionalCIToZone/Attribute:authority/Value:hidden_slave+' => '',
));

//
// Class: ResourceRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:ResourceRecord' => 'Resource record',
	'Class:ResourceRecord+' => 'DNS-resource record',
	'Class:ResourceRecord/Attribute:finalclass' => 'Type',
	'Class:ResourceRecord/Attribute:finalclass+' => '',
	'Class:ResourceRecord/Attribute:org_id' => 'Organisatie',
	'Class:ResourceRecord/Attribute:org_id+' => 'Organisatie waartoe het record behoort',
	'Class:ResourceRecord/Attribute:org_name' => 'Naam organisatie',
	'Class:ResourceRecord/Attribute:org_name+' => '',
	'Class:ResourceRecord/Attribute:name' => 'RR-naam',
	'Class:ResourceRecord/Attribute:name+' => '',
	'Class:ResourceRecord/Attribute:comment' => 'Commentaar',
	'Class:ResourceRecord/Attribute:comment+' => '',
	'Class:ResourceRecord/Attribute:zone_id' => 'Zone',
	'Class:ResourceRecord/Attribute:zone_id+' => 'Zone waartoe het record behoort',
	'Class:ResourceRecord/Attribute:zone_name' => 'Zonenaam',
	'Class:ResourceRecord/Attribute:zone_name+' => '',
	'Class:ResourceRecord/Attribute:overwrite_zone_ttl' => 'TTL van de zone overschrijven',
	'Class:ResourceRecord/Attribute:overwrite_zone_ttl+' => 'Al dan niet de TTL overschrijven die op zoneniveau is gedefinieerd',
	'Class:ResourceRecord/Attribute:overwrite_zone_ttl/Value:no' => 'Nee',
	'Class:ResourceRecord/Attribute:overwrite_zone_ttl/Value:no+' => '',
	'Class:ResourceRecord/Attribute:overwrite_zone_ttl/Value:yes' => 'Ja',
	'Class:ResourceRecord/Attribute:overwrite_zone_ttl/Value:yes+' => '',
	'Class:ResourceRecord/Attribute:ttl' => 'TTL',
	'Class:ResourceRecord/Attribute:ttl+' => 'Time To Live',
    'Class:ResourceRecord/Attribute:zone_file_format' => 'Formaat zonebestand',
    'Class:ResourceRecord/Attribute:zone_file_format+' => 'Formaat van het gegevensbestand dat de zone definieert',
	'ResourceRecord:Zone' => 'Zone',
	'ResourceRecord:Record' => 'RR-attributen',
    'ResourceRecord:RenderedInFile' => 'Weergave in gegevensbestand',
));

//
// Class: ResourceRecordType
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:ResourceRecordType' => 'Type resource record',
	'Class:ResourceRecordType+' => 'Type resource record dat niet door een specifieke klasse wordt afgedekt',
	'Class:ResourceRecordType/Attribute:name' => 'Type',
	'Class:ResourceRecordType/Attribute:name+' => 'Type zoals het in een DB-bestand verschijnt',
	'Class:ResourceRecordType/Attribute:description' => 'Omschrijving',
	'Class:ResourceRecordType/Attribute:description+' => '',
));

//
// Class: ARecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:ARecord' => 'A',
	'Class:ARecord+' => 'IPv4-adresrecord',
	'Class:ARecord/Attribute:ip_id' => 'IPv4-adres',
	'Class:ARecord/Attribute:ip_id+' => '',
	'Class:ARecord/Attribute:ip_fqdn' => 'FQDN van IPv4-adres',
	'Class:ARecord/Attribute:ip_fqdn+' => '',
));

//
// Class: AAAARecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:AAAARecord' => 'AAAA',
	'Class:AAAARecord+' => 'IPv6-adresrecord',
	'Class:AAAARecord/Attribute:ip_id' => 'IPv6-adres',
	'Class:AAAARecord/Attribute:ip_id+' => '',
	'Class:AAAARecord/Attribute:ip_fqdn' => 'FQDN van IPv6-adres',
	'Class:AAAARecord/Attribute:ip_fqdn+' => '',
));

//
// Class: CAARecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:CAARecord' => 'CAA',
	'Class:CAARecord+' => 'DNS Certification Authority Authorization-record',
	'Class:CAARecord/Attribute:flag' => 'Vlag',
	'Class:CAARecord/Attribute:flag+' => 'Geheel getal',
	'Class:CAARecord/Attribute:tag' => 'Tag',
	'Class:CAARecord/Attribute:tag+' => '',
	'Class:CAARecord/Attribute:tag/Value:issue' => 'Issue',
	'Class:CAARecord/Attribute:tag/Value:issue+' => '',
	'Class:CAARecord/Attribute:tag/Value:issuewild' => 'Issue Wild',
	'Class:CAARecord/Attribute:tag/Value:issuewild+' => '',
	'Class:CAARecord/Attribute:tag/Value:iodef' => 'Iodef',
	'Class:CAARecord/Attribute:tag/Value:iodef+' => '',
	'Class:CAARecord/Attribute:value' => 'Waarde',
	'Class:CAARecord/Attribute:value+' => 'Tekenreeksen die aan de tags gekoppeld zijn.',
));

//
// Class: CNAMERecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:CNAMERecord' => 'CNAME',
	'Class:CNAMERecord+' => 'Canonical Name-record',
	'Class:CNAMERecord/Attribute:cname' => 'Canonieke naam',
	'Class:CNAMERecord/Attribute:cname+' => 'Canonieke naam of echte naam',
));

//
// Class: DSRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DSRecord' => 'DS',
	'Class:DSRecord+' => 'Delegation Signer-record',
	'Class:DSRecord/Attribute:key_tag' => 'Key tag',
	'Class:DSRecord/Attribute:key_tag+' => 'Een korte numerieke waarde waarmee het betreffende DNSKEY-record snel kan worden geïdentificeerd',
	'Class:DSRecord/Attribute:algorithm' => 'Algoritme',
	'Class:DSRecord/Attribute:algorithm+' => 'Het algoritme van het betreffende DNSKEY-record',
	'Class:DSRecord/Attribute:digest_type' => 'Digesttype',
	'Class:DSRecord/Attribute:digest_type+' => 'Cryptografisch hash-algoritme dat gebruikt wordt om de digestwaarde te berekenen',
	'Class:DSRecord/Attribute:digest' => 'Digest',
	'Class:DSRecord/Attribute:digest+' => 'Een cryptografische hashwaarde van het betreffende DNSKEY-record',
));

//
// Class: GenericRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:GenericRecord' => 'GENERIC',
	'Class:GenericRecord+' => 'Generiek record',
	'Class:GenericRecord/Attribute:payload' => 'Payload',
	'Class:GenericRecord/Attribute:payload+' => 'Alles wat het DB-bestand na de declaratie van het resource record moet bevatten',
	'Class:GenericRecord/Attribute:rrtype_id' => 'Type',
	'Class:GenericRecord/Attribute:rrtype_id+' => 'Type resource record',
	'Class:GenericRecord/Attribute:rrtype_name' => 'Naam type',
	'Class:GenericRecord/Attribute:rrtype_name+' => '',
));

//
// Class: MXRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:MXRecord' => 'MX',
	'Class:MXRecord+' => 'Mail Exchanger-record',
	'Class:MXRecord/Attribute:preference' => 'Voorkeur',
	'Class:MXRecord/Attribute:preference+' => 'Een geheel getal dat de voorkeur voor een mailserver aangeeft',
	'Class:MXRecord/Attribute:exchange' => 'Mailserver',
	'Class:MXRecord/Attribute:exchange+' => 'De domeinnaam van de mailserver',
));

//
// Class: NSRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NSRecord' => 'NS',
	'Class:NSRecord+' => 'Name Server-record',
	'Class:NSRecord/Attribute:nsname' => 'Naamserver',
	'Class:NSRecord/Attribute:nsname+' => 'De hostnaam van de naamserver',
));

//
// Class: OPENPGPKEYRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:OPENPGPKEYRecord' => 'OPENPGPKEY',
	'Class:OPENPGPKEYRecord+' => 'Record voor publieke OpenPGP-sleutel',
	'Class:OPENPGPKEYRecord/Attribute:key' => 'Publieke OpenPGP-sleutel',
	'Class:OPENPGPKEYRecord/Attribute:key+' => 'Een overdraagbare publieke OpenPGP-sleutel (OpenPGP Transferable Public Key)',
));

//
// Class: PTRRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:PTRRecord' => 'PTR',
	'Class:PTRRecord+' => 'Pointer-record',
	'Class:PTRRecord/Attribute:hostname' => 'Hostnaam',
	'Class:PTRRecord/Attribute:hostname+' => 'De servernaam die aan het IP-adres gekoppeld is',
));

//
// Class: SOARecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:SOARecord' => 'SOA',
	'Class:SOARecord+' => 'Start of Authority-record',
	'Class:SOARecord/Attribute:sourcedname' => 'Masterserver',
	'Class:SOARecord/Attribute:sourcedname+' => '',
	'Class:SOARecord/Attribute:mbox' => 'Hostmaster-mailbox',
	'Class:SOARecord/Attribute:mbox+' => '',
	'Class:SOARecord/Attribute:serial' => 'Serienummer',
	'Class:SOARecord/Attribute:serial+' => '',
	'Class:SOARecord/Attribute:refresh' => 'Vernieuwen',
	'Class:SOARecord/Attribute:refresh+' => '',
	'Class:SOARecord/Attribute:retry' => 'Opnieuw proberen',
	'Class:SOARecord/Attribute:retry+' => '',
	'Class:SOARecord/Attribute:expire' => 'Verlopen',
	'Class:SOARecord/Attribute:expire+' => '',
	'Class:SOARecord/Attribute:minimum' => 'Minimum',
	'Class:SOARecord/Attribute:minimum+' => 'De TTL voor negatieve antwoorden',
));

//
// Class: SRVRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:SRVRecord' => 'SRV',
	'Class:SRVRecord+' => 'Service-record',
	'Class:SRVRecord/Attribute:priority' => 'Prioriteit',
	'Class:SRVRecord/Attribute:priority+' => 'Een geheel getal dat de prioriteit van deze doelhost bepaalt',
	'Class:SRVRecord/Attribute:weight' => 'Gewicht',
	'Class:SRVRecord/Attribute:weight+' => 'Relatief gewicht voor items met dezelfde prioriteit',
	'Class:SRVRecord/Attribute:port' => 'Poort',
	'Class:SRVRecord/Attribute:port+' => 'TCP- of UDP-poort waarop de opgegeven service te vinden is',
	'Class:SRVRecord/Attribute:target' => 'Doel',
	'Class:SRVRecord/Attribute:target+' => 'De domeinnaam van de doelhost die deze service levert',
));

//
// Class: SSHFPRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:SSHFPRecord' => 'SSHFP',
	'Class:SSHFPRecord+' => 'Secure SHell Fingerprint-record',
	'Class:SSHFPRecord/Attribute:algorithm' => 'Algoritme',
	'Class:SSHFPRecord/Attribute:algorithm+' => 'Het algoritme van het betreffende SSHFP-record',
	'Class:SSHFPRecord/Attribute:type' => 'Digesttype',
	'Class:SSHFPRecord/Attribute:type+' => 'Cryptografisch hash-algoritme dat gebruikt wordt om de digestwaarde te berekenen',
	'Class:SSHFPRecord/Attribute:fingerprint' => 'Vingerafdruk',
	'Class:SSHFPRecord/Attribute:fingerprint+' => 'De hexadecimale weergave van de hashwaarde van de SSH-sleutel als tekst',
));

//
// Class: TLSARecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:TLSARecord' => 'TLSA',
	'Class:TLSARecord+' => 'TLSA-certificaatkoppelingsrecord',
	'Class:TLSARecord/Attribute:certificate_usage' => 'Certificaatgebruik',
	'Class:TLSARecord/Attribute:certificate_usage+' => 'Geheel getal',
	'Class:TLSARecord/Attribute:selector' => 'Selector',
	'Class:TLSARecord/Attribute:selector+' => 'Geheel getal',
	'Class:TLSARecord/Attribute:matching_type' => 'Matching type',
	'Class:TLSARecord/Attribute:matching_type+' => 'Geheel getal',
	'Class:TLSARecord/Attribute:data' => 'Certificaatkoppelingsgegevens',
	'Class:TLSARecord/Attribute:data+' => 'De feitelijke gegevens die moeten overeenkomen, gegeven de instellingen van de andere velden',
));

//
// Class: TXTRecord
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:TXTRecord' => 'TXT',
	'Class:TXTRecord+' => 'Tekstrecord',
	'Class:TXTRecord/Attribute:txt' => 'Tekst',
	'Class:TXTRecord/Attribute:txt+' => 'Vrije tekst van willekeurig type',
	'Class:TXTRecord/Attribute:previous_segment_id' => 'Vorig segment',
	'Class:TXTRecord/Attribute:previous_segment_id+' => 'Tekstrecord dat het vorige deel bevat van de lange tekenreeks (> 255 bytes) die over dit tekstrecord en andere tekstrecords is verdeeld.',
	'Class:TXTRecord/Attribute:next_segment_id' => 'Volgend segment',
	'Class:TXTRecord/Attribute:next_segment_id+' => 'Tekstrecord dat het volgende deel bevat van de lange tekenreeks (> 255 bytes) die over dit tekstrecord en andere tekstrecords is verdeeld.',
	'TXTRecord:Chaining' => 'Koppeling van segmenten',
));

//
// Management of zones
//
Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'UI:ZoneManagement:Action:New:Zone:V4:WrongFormat' => 'Onjuist formaat: het formaat van een IPv4-reverse zone is x.[y.][z.]in-addr.arpa. of u-v.x.y.z.in-addr.arpa. !',
	'UI:ZoneManagement:Action:New:Zone:V6:WrongFormat' => 'Onjuist formaat: het formaat van een IPv6-reverse zone is x1.[x2.]...[xi.]ip6.arpa. !',
	'UI:ZoneManagement:Action:New:Zone:SerialOutOfRange' => 'Het serienummer moet tussen 0 en 4294967295 liggen!',
	'UI:ZoneManagement:Action:New:lnkFunctionalCIToZone:WrongCIClass' => 'Een gezaghebbende server kan alleen van de klasse Server, Virtuele machine, Netwerkapparaat, Netwerkcluster of Applicatie-oplossing zijn!',
));

//
// Management of data files
//
Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'UI:ZoneManagement:Action:DataFileDisplay:Zone' => 'Gegevensbestand',
	'UI:ZoneManagement:Action:DataFileDisplay:Zone:Menu' => 'Gegevensbestand weergeven',
	'UI:ZoneManagement:Action:DataFileDisplay:Zone:PageTitle_Object_Class' => '%1$s - gegevensbestand %2$s',
	'UI:ZoneManagement:Action:DataFileDisplay:Zone:Title_Class_Object' => 'Gegevensbestand van %1$s: %2$s',
	'UI:ZoneManagement:Action:DataFileDisplay:Zone:sort_by_record' => 'Gegevensbestand weergeven gesorteerd op record',
	'UI:ZoneManagement:Action:DataFileDisplay:Zone:sort_by_char' => 'Gegevensbestand weergeven in alfabetische volgorde',
	'UI:ZoneManagement:Action:Details:Zone:Menu' => 'Details',
));

//
// Management of records
//
Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'UI:ZoneManagement:Action:New:PTRRecord:V4:WrongNumberOfDigit' => 'Onjuist formaat: IPv4-PTR-records bestaan uit 4 / 5 "getallen" - x.y.z.t.in-addr.arpa. / w.u-v.x.y.z.in-addr.arpa. !',
	'UI:ZoneManagement:Action:New:PTRRecord:V4:IPNotInZone' => 'Het laatste getal van een PTR in een zone kleiner dan klasse C moet binnen het bereik liggen dat door de volgende getallen wordt gedefinieerd (w in [u,v] voor w.u-v.x.y.z.in-addr.arpa.) !',
	'UI:ZoneManagement:Action:New:PTRRecord:V4:IpNotInRange' => 'Onjuist formaat: IPv4-getallen liggen binnen het bereik 0 - 255!',
	'UI:ZoneManagement:Action:New:PTRRecord:V4:WrongFormat' => 'Onjuist formaat: het formaat van IPv4-PTR-records is x.y.z.t.in-addr.arpa. of w.u-v.x.y.z.in-addr.arpa !',
	'UI:ZoneManagement:Action:New:PTRRecord:V6:WrongNumberOfDigit' => 'Onjuist formaat: IPv6-PTR-records bestaan uit 32 getallen - x1.x2....x32.ip6.arpa. !',
	'UI:ZoneManagement:Action:New:PTRRecord:V6:IpNotInRange' => 'Onjuist formaat: IPv6-getallen liggen binnen het bereik 0 - F, hexadecimaal!',
	'UI:ZoneManagement:Action:New:PTRRecord:V6:WrongFormat' => 'Onjuist formaat: het formaat van IPv6-PTR-records is x1.x2....x32.ip6.arpa. !',

	'UI:ZoneManagement:Action:IPObject:UpdateRR' => 'DNS-RR\'s aanmaken / bijwerken',
	'UI:ZoneManagement:Action:IPObject:DeleteRR' => 'DNS-RR\'s verwijderen',

	'UI:ZoneManagement:Action:IPAddress:UpdateRR' => 'DNS-RR\'s aanmaken / bijwerken',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:Error:NoShortName' => 'Het IP-adres heeft geen korte naam!',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:Error:NoDomainName' => 'Het IP-adres heeft geen domeinnaam!',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:Error:CannotFindZone:direct' => 'Kan geen forward zone vinden voor het opgegeven domein en de opgegeven view!',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:Error:CannotFindZone:ipv4reverse' => 'Kan geen reverse zone vinden!',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:Error:CannotFindZone:ipv6reverse' => 'Kan geen reverse zone vinden!',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:HasNotRun' => 'Er is geen resource record aangemaakt op basis van het adres: %1$s',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:HasErrors' => 'Er zijn fouten gevonden: %1$s',
	'UI:ZoneManagement:Action:IPAddress:UpdateRRs:HasRun' => 'De resource records die aan het IP-adres gekoppeld zijn, zijn aangemaakt of bijgewerkt.',
	'UI:ZoneManagement:Action:IPAddress:CleanRRs:HasRun' => 'De resource records die aan het IP-adres gekoppeld zijn, zijn verwijderd.',
	'UI:ZoneManagement:Action:IPAddress:DeleteRR' => 'DNS-RR\'s verwijderen',

	'UI:ZoneManagement:Action:IPSubnet:UpdateRRs:HasNotRun' => 'Er is geen resource record aangemaakt op basis van het subnet: %1$s',
	'UI:ZoneManagement:Action:IPSubnet:UpdateRRs:HasRun' => 'De resource records die aan de IP-adressen van het subnet gekoppeld zijn, zijn aangemaakt of bijgewerkt.',
	'UI:ZoneManagement:Action:IPSubnet:CleanRRs:HasRun' => 'De resource records die aan de IP-adressen van het subnet gekoppeld zijn, zijn verwijderd.',
));

//
// Application Menu
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:DNSManagement' => 'DNS-beheer',
	'Menu:DNSManagement+' => '',
	'Menu:NameSpace' => 'Naamruimte',
	'Menu:NameSpace+' => 'Overzicht van alle DNS-objecten',
	'Menu:DNSSpace:MainObjects' => 'Structurele objecten',
	'Title:Zones:DirectMapping' => 'Forward zones',
	'Title:Zones:V4ReverseMapping' => 'IPv4-reverse zones',
	'Title:Zones:V6ReverseMapping' => 'IPv6-reverse zones',
	'Menu:DNSSpace:ResourceRecords' => 'Gangbare resource records',
	'Menu:DNSSpace:SecurityResourceRecords' => 'Resource records voor beveiliging',
	'Menu:DNSSpace:GenericResourceRecords' => 'Generieke resource records',
	'Menu:View' => 'Views',
	'Menu:View+' => 'Lijst van alle DNS-views',
	'Menu:Domain' => 'Domeinen',
	'Menu:Domain+' => 'Lijst van alle DNS-domeinen',
	'Menu:Zone' => 'Zones',
	'Menu:Zone+' => 'Lijst van alle DNS-zones',
	'Menu:ZoneManagement:ResourceRecords' => 'Resource records',
	'Menu:ZoneManagement:ResourceRecords+' => 'DNS-resource records',
	'Menu:NewResourceRecord' => 'Nieuw RR',
	'Menu:NewResourceRecord+' => 'Een nieuw DNS-resource record aanmaken',
	'Menu:SearchResourceRecord' => 'RR\'s zoeken',
	'Menu:SearchResourceRecord+' => 'DNS-resource records zoeken',
	'Menu:ARecord' => 'A',
	'Menu:ARecord+' => 'Lijst van alle A-records',
	'Menu:AAAARecord' => 'AAAA',
	'Menu:AAAARecord+' => 'Lijst van alle AAAA-records',
	'Menu:CAARecord' => 'CAA',
	'Menu:CAARecord+' => 'Lijst van alle CAA-records',
	'Menu:CNAMERecord' => 'CNAME',
	'Menu:CNAMERecord+' => 'Lijst van alle CNAME-records',
	'Menu:DSRecord' => 'DS',
	'Menu:DSRecord+' => 'Lijst van alle DS-records',
	'Menu:MXRecord' => 'MX',
	'Menu:MXRecord+' => 'Lijst van alle MX-records',
	'Menu:NSRecord' => 'NS',
	'Menu:NSRecord+' => 'Lijst van alle NS-records',
	'Menu:OPENPGPKEYRecord' => 'OPENPGPKEY',
	'Menu:OPENPGPKEYRecord+' => 'Lijst van alle OPENPGPKEY-records',
	'Menu:PTRRecord' => 'PTR',
	'Menu:PTRRecord+' => 'Lijst van alle PTR-records',
	'Menu:SOARecord' => 'SOA',
	'Menu:SOARecord+' => 'Lijst van alle SOA-records',
	'Menu:SRVRecord' => 'SRV',
	'Menu:SRVRecord+' => 'Lijst van alle SRV-records',
	'Menu:SSHFPRecord' => 'SSHFP',
	'Menu:SSHFPRecord+' => 'Lijst van alle SSHFP-records',
	'Menu:TLSARecord' => 'TLSA',
	'Menu:TLSARecord+' => 'Lijst van alle TLSA-records',
	'Menu:TXTRecord' => 'TXT',
	'Menu:TXTRecord+' => 'Lijst van alle TXT-records',
	'Menu:GenericRecord' => 'GENERIC',
	'Menu:GenericRecord+' => 'Lijst van alle generieke of aangepaste records',
));
