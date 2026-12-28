<?php

declare(strict_types=1);

namespace SoleEngineWP;

if (!defined("ABSPATH")) {
    exit;
}

   
                   
  
                                                
                                                                                
                                                                
                                                                             
                                                              
                                                                                      
                                                                     
               
  
                                                                           
                                                                              
                                   
   

require_once __DIR__ . "/contracts.php";


                                                                             
                              
                                                                             

                                                         
interface Indexing_AttributeIndexerInterface {
    public const META_VERSION = "sole_engine_attribute_hash";
    public const RETRY_WAITING = "attribute_retry_waiting";
                                                                   
    public function process(\WP_Post $post, bool $force = false, ?Indexing_AttributeBudgetInterface $budget = null): ?string;
                                                                                
    public function processUnpublish(int $postId): ?string;
                                                                     
    public function wasIndexAccepted(): bool;
}

                                                                    
interface Indexing_AttributeBudgetInterface {
    public function hasRoom(): bool;
                                                        
    public function reserve(): bool;
}

                                                             
interface Indexing_AttributeReceiptInterface {
                                                            
    public function rows(int $postId): ?array;
                                                                      
    public function begin(int $postId, ?array $observed = null): ?string;
                                                                                    
    public function beginOperation(int $postId, array $rows, string $site, string $mark, bool $delete): ?string;
                                                                            
    public function isWaiting(array $rows, string $site, string $mark, int $now, bool $delete = false): bool;
                                                                               
    public function failAttempt(int $postId, string $pending): bool;
                                                                               
    public function interrupted(array $rows, string $site, string $mark, int $now): ?string;
                                                                                 
    public function adoptLegacy(int $postId, string $site, array $history, int $hold): ?string;
                                                                           
    public function deferDelete(int $postId, string $pending): bool;
                                                                    
    public function accept(int $postId, string $pending, string $site, string $version): bool;
                                                                                 
    public function acceptDeletion(int $postId, string $pending, string $site): bool;
                                                             
    public function acceptedValue(string $site, string $version): string;
                                                                    
    public function deletionValue(string $site): string;
                                                                                  
    public function deletionCurrent(array $rows, string $site): bool;
                                                                     
    public function currentForSite(array $rows, string $site): bool;
                                                                   
    public function invalidateObserved(int $postId, array $row): bool;
                                                                             
    public function reconcileSource(int $postId, array $row, string $site, string $version): bool;
                                                                                   
    public function deferUnreadable(int $postId, array $rows, string $site): bool;
                                                          
    public function sourceReadDeferred(array $rows, string $site, int $now): bool;
                                                                          
    public function removeObserved(int $postId, array $row): bool;
                                                                             
    public function releaseStops(): bool;
                                                            
    public function ensureOwed(int $postId): bool;
}

                                                                     
interface Indexing_AttributeStateCodecInterface {
                                                                               
    public function encode(string $state, int $hold, array $data): ?string;
                                                                               
    public function decode(string $value): ?array;
}

                      
interface Indexing_BatchReportInterface {
                                                                           
    public function processed(): int;
                                                                 
    public function failed(): int;
                                                 
    public function isPausedByPurge(): bool;
                                                                
    public function lastErrorCode(): ?string;
}

                                                                        
                                                                                
                                                        
interface Indexing_ContentRecordsInterface extends Indexing_ContentProcessorInterface {
                                                 
    public function isProtected(\WP_Post $post): bool;
                                             
    public function isPublicPostType(string $postType): bool;
                                                          
    public function isIndexable(\WP_Post $post): bool;
                             
    public function publicPostTypes(): array;
                                       
    public function readFreshPost(int $postId): ?\WP_Post;
                                    
    public function getStoredHash(int $postId): ?string;
                                  
    public function storeHash(int $postId, string $hash, bool $preserveFailures = false): void;
                                   
    public function removeHash(int $postId): void;
                                                                 
                                        
    public function removeWithdrawal(int $postId): void;
                                                              
    public function clearWithdrawal(int $postId): bool;
                                                      
    public function removeAllWithdrawals(): bool;
                                                       
    public function isWithdrawalOwed(\WP_Post $post, string $siteId): bool;
                                                                    
    public function withdraw(int $postId, Indexing_EmbeddingsClientInterface $client): array;
                                                                       
    public function discardSendIfProtected(int $postId): bool;
                                            
    public function removeAllHashes(): bool;
                                                            
    public function removeAllMetaKey(string $metaKey): bool;
                                                                                     
    public function resetAttributeReceipts(): bool;
                                                                           
    public function attributeReceiptsMayNeedReset(): bool;
                                                                     
    public function metaKeyMayRemain(string $metaKey): bool;
                                              
    public function removeAllHashesWasEffective(): bool;
                                                   
    public function needsIndexing(\WP_Post $post): bool;
                                          
    public function encodeVersionInput(\WP_Post $post): string;
                                                   
    public function computeLegacyHash(\WP_Post $post): string;
                                                           
    public function removeHashIfStill(int $postId, string $hash): bool;
	   
                                                                    
   
                                                            
    
	public function formatAttributes( array $attributes ): ?string;
                                               
    public function buildChunkPayload(\WP_Post $post, string $contentVersion): array;
}

                                                                                     
interface Indexing_ProtectionListReaderInterface {
	   
                                                               
   
                          
    
	public function read(): ?array;
}

                                                                        
interface Indexing_ReconciliationFieldsInterface {
                                                        
    public function fields(\WP_Post $post, ?string $attributeSnapshot, ?string $receipt, bool $receiptRead): ?array;
}

                                                                        
interface Indexing_ReconciliationListReaderInterface {
    public function read(): ?Indexing_ReconciliationListInterface;
}

                                                                                
interface Indexing_ReconciliationOptionsInterface {
    public function matches(): bool;
}

                                                                        
interface Indexing_ReconciliationSourceInterface {
    public function post(): \WP_Post;
    public function receipt(): ?string;
    public function receiptRead(): bool;
}

interface Indexing_ReconciliationSourceReaderInterface {
    public function read(int $postId): ?Indexing_ReconciliationSourceInterface;
}

                                            
interface Indexing_EmbeddingsClientInterface {
                                                                        
                                                                         
                                                                
    public const ERROR_CONFIG_MISSING = "config_missing";

                                  
    public function indexChunks(array $chunks, ?string $expectedSite = null): array;
                                                      
    public function currentSiteId(): string;
                                                      
    public function deleteBySelectors(array $selectors, ?string $expectedSite = null): array;
                                            
    public function fetchReindexPending(?string $cursor, int $limit): array;
                                                 
    public function fetchSpace(): array;
}

                                                                            
                                                                   
interface Indexing_ObservedEmbeddingsInterface extends Indexing_EmbeddingsClientInterface {
                                                                                                
    public function indexObservedChunks(array $chunks, string $expectedScope): array;
}

                                                            
interface Indexing_ReconciliationEmbeddingsInterface extends Indexing_EmbeddingsClientInterface {
                                                                         
    public function currentReconciliationSiteId(): ?string;
                                                                         
                                   
    public function reconciliationSiteDiverges(): bool;
                                                                        
    public function reconciliationScopeIsCurrent(string $expectedScope): bool;
                                       
    public function submitReconciliation(Indexing_ReconciliationListInterface $list, string $day): array;
}

                                                                           
interface Indexing_ReconciliationCompareInterface {
                                                     
    public function compareReconciliationFields(array $fields, string $expectedScope): array;
}

                                                                            
                                                             
interface Indexing_FailureLedgerInterface {
                                                                             
                                     
    public function isSiteClassError(string $code): bool;
                                                                            
                                                                            
    public function mustWait(int $postId, string $mark): bool;
                                                              
    public function mustWaitForField(int $postId, string $mark, bool $attribute): bool;
                                                                                              
    public function releaseLegacyProductEdit(\WP_Post $saved, \WP_Post $before): ?bool;
                                                                                     
    public function moveLegacyAttributeHistory(int $postId, string $site, Indexing_AttributeReceiptInterface $receipt): bool;
                                                                          
    public function recordFailure(int $postId, string $mark, bool $attribute = false): string;
                                                                       
    public function recordAccepted(): void;
                                        
    public function clearPost(int $postId): void;
                                                                          
    public function clearFieldFailure(int $postId, bool $attribute): void;
                                                                 
    public function beginAttempt(int $postId, string $token): void;
                                                                          
    public function endAttempt(int $postId, string $token): void;
                                                                     
                        
    public function liveAttemptPostIds(): array;
                                                                        
                                                                                        
    public function staleAttempts(): array;
                                                                 
    public function recordInterrupted(int $postId, string $mark, int $since, bool $attribute = false): string;
                                                                       
    public function outcomeLine(int $postId, string $outcome, string $code): ?string;
                                                                          
    public function sqlNotWaiting(string $alias): string;
    public function sqlWaiting(string $alias): string;
    public function sqlWaitingUntil(string $alias): string;
    public function sqlKnownContentFailure(string $alias): ?string;
    public function sqlStopped(string $alias): string;
    public function sqlNotStopped(string $alias): string;
    public function sqlHasRecord(string $alias): string;
    public function sqlNoRecord(string $alias): string;
                                                                     
    public function releaseAll(): bool;
                                                                           
    public function clearEverything(): bool;
}

                                                                      
interface Indexing_FieldMoveReceiptsInterface extends Indexing_FieldMoveGuardInterface {
                                                                               
                                                                                
    public function invalidateIfMoved(\WP_Post $saved, ?\WP_Post $before): ?string;
                                                        
    public function reportIfStanding(int $postId, string $receipt): void;
}

                                                       
interface Indexing_ReportingBulkIndexerInterface extends Indexing_BulkIndexerInterface {
                                     
    public function runReportedBatch(): Indexing_BatchReportInterface;
                                                                            
    public function didLastReindexClear(): bool;
}

                                                                               
interface Indexing_WooAttributesInterface {
    public function snapshot(int $postId): ?string;
    public function version(string $text): string;
    public function retryHash(\WP_Post $post): string;
}

                                                    
interface Indexing_WpdbInterface {
                                                             
    public static function isAskable(mixed $wpdb): bool;
}


                                                                             
         
                                                                             
  
         


                                                                             
        
                                                                             
  
         


                                                                             
          
                                                                             

final class Indexing_AttributeBudget implements Indexing_AttributeBudgetInterface {
    private int $remaining;

    public function __construct(int $slots) {
        $this->remaining = \max(0, $slots);
    }

    public function hasRoom(): bool {
        return $this->remaining > 0;
    }

    public function reserve(): bool {
        if (!$this->hasRoom()) {
            return false;
        }
        $this->remaining--;
        return true;
    }
}

                                                                                 
final class Indexing_AttributeIndexer implements Indexing_AttributeIndexerInterface {
    private Indexing_ContentRecordsInterface $processor;
    private Indexing_WooAttributesInterface $source;
    private Indexing_EmbeddingsClientInterface $client;
    private Config_StoreInterface $config;
    private Indexing_AttributeReceiptInterface $receipt;
    private bool $indexAccepted = false;

    public function __construct(
        Indexing_ContentRecordsInterface $processor,
        Indexing_WooAttributesInterface $source,
        Indexing_EmbeddingsClientInterface $client,
        Config_StoreInterface $config,
        ?Indexing_AttributeReceiptInterface $receipt = null
    ) {
        $this->processor = $processor;
        $this->source = $source;
        $this->client = $client;
        $this->config = $config;
        $this->receipt = $receipt ?? new Indexing_AttributeReceipt();
    }

                                                                            
    public function process(\WP_Post $post, bool $force = false, ?Indexing_AttributeBudgetInterface $budget = null): ?string {
        $this->indexAccepted = false;
        if ($budget !== null && !$budget->hasRoom()) {
            return self::RETRY_WAITING;
        }
        if (!Indexing_BulkIndexer::configurationIsUsable($this->config)) {
            return Indexing_EmbeddingsClientInterface::ERROR_CONFIG_MISSING;
        }
        $fresh = $this->processor->readFreshPost($post->ID);
        if ($fresh === null || $fresh->post_type !== "product" || $this->processor->isProtected($fresh)) {
            return "attribute_post_ineligible";
        }
        if ($fresh->post_status !== "publish") {
            return $this->retryUnpublished($fresh->ID, $budget);
        }
        if (!$this->processor->isIndexable($fresh)) {
            return "attribute_post_ineligible";
        }
        $site = $this->client->currentSiteId();
        if ($site === "") {
            return "attribute_site_unavailable";
        }
        $rows = $this->receipt->rows($post->ID);
        if ($rows === null) {
            return "attribute_receipt_read_failed";
        }
        if ($this->receipt->sourceReadDeferred($rows, $site, \time())) {
            return self::RETRY_WAITING;
        }
        $text = $this->source->snapshot($post->ID);
        if ($text === null) {
            return \count($rows) > 1 || $this->receipt->deferUnreadable($post->ID, $rows, $site)
                ? "attribute_source_unavailable" : "attribute_receipt_write_failed";
        }
        $version = $this->source->version($text);
        if (!$force && \count($rows) === 1 && $rows[0]["value"] === $this->receipt->acceptedValue($site, $version)) {
            return null;
        }
        $operation = $this->openAttempt($post->ID, $rows, $site, \substr($version, 0, 16), $text === "");
        if ($operation["pending"] === null) {
            return $operation["error"];
        }
        $pending = $operation["pending"];
        $fresh = $this->processor->readFreshPost($post->ID);
        if ($fresh === null || $fresh->post_type !== "product" || !$this->processor->isIndexable($fresh)
            || !$this->configurationStillUsable() || $this->client->currentSiteId() !== $site
            || $this->source->snapshot($post->ID) !== $text) {
            return $this->deferAttempt($post->ID, $pending, "attribute_source_changed");
        }
        if ($text === "") {
            $budget?->reserve();
            $result = $this->client->deleteBySelectors(Indexing_ContentProcessor::deleteSelectorsFor($post->ID, Indexing_ContentProcessor::ATTRIBUTES_ONLY), $site);
        } else {
            if (!$this->processor->clearWithdrawal($post->ID)) {
                return $this->deferAttempt($post->ID, $pending, "withdrawal_record_clear_failed");
            }
            $budget?->reserve();
            $result = $this->client->indexChunks([[
                "source_type" => "wp_post", "entity_id" => (string) $post->ID,
                "field" => Indexing_SearchHitResolverInterface::FIELD_PRODUCT_ATTRIBUTES,
                "chunk_ord" => 0, "content_version" => $version, "text" => $text,
            ]], $site);
            $this->indexAccepted = $result["error"] === null;
        }
                                                                              
                                   
        if ($this->processor->discardSendIfProtected($post->ID)) {
            return $this->invalidateAfterSend($post->ID, $pending, "attribute_post_ineligible");
        }
        $after = $this->processor->readFreshPost($post->ID);
        if ($after === null || $after->post_type !== "product" || !$this->processor->isIndexable($after)) {
            if ($text === "" && $after !== null && $after->post_type === "product"
                && $after->post_status !== "publish" && !$this->processor->isProtected($after)
                && ($result["error"] !== null || ($result["site_id"] ?? null) !== $site)) {
                                                                                
                $rows = $this->receipt->rows($post->ID);
                if ($rows !== null && \count($rows) === 1 && $rows[0]["value"] === $pending
                    && !$this->receipt->deferDelete($post->ID, $pending)) {
                    return "attribute_receipt_write_failed";
                }
                Indexing_BulkIndexer::requestDrainAndArm($this->config);
                return $result["error"] ?? "attribute_site_changed";
            }
            if ($text !== "" && $after !== null && !$this->configurationStillUsable()) {
                return Indexing_EmbeddingsClientInterface::ERROR_CONFIG_MISSING;
            }
            if ($text !== "" && $this->configurationStillUsable() && ($budget === null || $budget->reserve())) {
                                                                              
                $cleanup = $this->client->deleteBySelectors(Indexing_ContentProcessor::deleteSelectorsFor($post->ID, Indexing_ContentProcessor::ATTRIBUTES_ONLY), $site);
                if ($cleanup["error"] !== null) {
                    if ($after !== null) {
                        return $this->invalidateAfterSend($post->ID, $pending, $cleanup["error"]);
                    }
                    return $cleanup["error"];
                }
            }
            return $this->invalidateAfterSend($post->ID, $pending, "attribute_post_ineligible");
        }
        if ($result["error"] !== null) {
            if (!$this->matches($post->ID, $text)) {
                return $this->invalidateAfterSend($post->ID, $pending, $result["error"]);
            }
            return $this->recordAttemptError($post->ID, $pending, $result["error"]);
        }
        if ($this->client->currentSiteId() !== $site || ($text === "" && ($result["site_id"] ?? null) !== $site)
            || !$this->matches($post->ID, $text)) {
            return $this->invalidateAfterSend($post->ID, $pending, "attribute_source_changed");
        }
        if (!$this->receipt->accept($post->ID, $pending, $site, $version)) {
                                                                               
                                                                                  
            return $this->invalidateAfterSend($post->ID, $pending, "attribute_receipt_write_failed");
        }
        if (!$this->receiptStillCurrent($post->ID, $text, $site)) {
            return $this->invalidateAfterSend($post->ID, $pending, "attribute_source_changed");
        }
        return null;
    }

    public function wasIndexAccepted(): bool {
        return $this->indexAccepted;
    }

    public function processUnpublish(int $postId): ?string {
        $site = $this->client->currentSiteId();
        $rows = $this->receipt->rows($postId);
        $pending = null;
        $localError = $rows === null ? "attribute_receipt_read_failed" : null;
        if ($rows !== null && $this->canDeleteUnpublished($postId, $site)) {
            $operation = $this->openAttempt($postId, $rows, $site, $this->unpublishedMark($postId), true);
            $pending = $operation["pending"];
            if ($operation["error"] !== self::RETRY_WAITING) {
                $localError = $operation["error"];
            }
        }
                                                                           
                                                                            
        $result = $this->client->deleteBySelectors(Indexing_ContentProcessor::deleteSelectorsFor($postId));
        if ($pending !== null) {
            return $this->finishUnpublished($postId, $site, $pending, $result);
        }
        $fresh = $this->processor->readFreshPost($postId);
        if ($fresh !== null && $this->processor->isIndexable($fresh) && $result["site_id"] === $site
            && !$this->receipt->ensureOwed($postId)) {
            Indexing_BulkIndexer::requestAttributeScan($this->config, $site);
            return "attribute_receipt_write_failed";
        }
        return $result["error"] ?? $localError;
    }

    private function matches(int $postId, string $text): bool {
        $post = $this->processor->readFreshPost($postId);
        return $post !== null && $post->post_type === "product" && $this->processor->isIndexable($post)
            && $this->source->snapshot($postId) === $text;
    }

    private function receiptStillCurrent(int $postId, string $text, string $site): bool {
        return $this->client->currentSiteId() === $site && $this->matches($postId, $text);
    }

    private function configurationStillUsable(): bool {
        return Indexing_BulkIndexer::configurationIsUsable($this->config);
    }

    private function invalidateAfterSend(int $postId, string $pending, string $error): string {
        $post = $this->processor->readFreshPost($postId);
        $rows = $this->receipt->rows($postId);
        if ($post !== null && !$this->processor->isProtected($post)
            && $rows !== null && \count($rows) === 1 && $rows[0]["value"] === $pending) {
            if (!$this->receipt->deferDelete($postId, $pending)) {
                $error = "attribute_receipt_write_failed";
            }
        } elseif ($post !== null && !$this->processor->isProtected($post) && $rows !== null) {
            foreach ($rows as $row) {
                if (!$this->receipt->invalidateObserved($postId, $row)) {
                    $error = "attribute_receipt_write_failed";
                }
            }
        }
                                                                       
                                                                               
        Indexing_BulkIndexer::requestAttributeScan($this->config, $this->client->currentSiteId());
        return $error;
    }

    private function retryUnpublished(int $postId, ?Indexing_AttributeBudgetInterface $budget): ?string {
        $site = $this->client->currentSiteId();
        if ($site === "") {
            return "attribute_site_unavailable";
        }
        $rows = $this->receipt->rows($postId);
        if ($rows === null) {
            return "attribute_receipt_read_failed";
        }
        if ($this->receipt->deletionCurrent($rows, $site)) {
            return null;
        }
        $operation = $this->openAttempt($postId, $rows, $site, $this->unpublishedMark($postId), true);
        if ($operation["pending"] === null) {
            return $operation["error"];
        }
        $pending = $operation["pending"];
        if (!$this->canDeleteUnpublished($postId, $site)) {
            return $this->deferAttempt($postId, $pending, "attribute_source_changed");
        }
        $budget?->reserve();
        $result = $this->client->deleteBySelectors(Indexing_ContentProcessor::deleteSelectorsFor($postId, Indexing_ContentProcessor::ATTRIBUTES_ONLY), $site);
        return $this->finishUnpublished($postId, $site, $pending, $result);
    }

    private function unpublishedMark(int $postId): string {
        return \substr(\hash("sha256", "unpublished:" . $postId), 0, 16);
    }

                                                                               
    private function finishUnpublished(int $postId, string $site, string $pending, array $result): ?string {
        if ($result["error"] !== null || ($result["site_id"] ?? null) !== $site) {
            return $this->recordAttemptError($postId, $pending, $result["error"] ?? "attribute_site_changed");
        }
        if (!$this->canDeleteUnpublished($postId, $site)) {
            return $this->invalidateAfterSend($postId, $pending, "attribute_source_changed");
        }
        if (!$this->receipt->acceptDeletion($postId, $pending, $site)) {
            return $this->invalidateAfterSend($postId, $pending, "attribute_receipt_write_failed");
        }
        return null;
    }

                                                          
    private function openAttempt(int $postId, array $rows, string $site, string $mark, bool $delete): array {
        $now = \time();
        if ($this->receipt->isWaiting($rows, $site, $mark, $now, $delete)) {
            return ["pending" => null, "error" => self::RETRY_WAITING];
        }
        Indexing_BulkIndexer::requestDrainAndArm($this->config);
        $interrupted = $this->receipt->interrupted($rows, $site, $mark, $now);
        if ($interrupted !== null) {
            $recorded = $this->receipt->failAttempt($postId, $interrupted);
            return ["pending" => null, "error" => $recorded ? "attribute_attempt_interrupted" : "attribute_receipt_write_failed"];
        }
        $pending = $this->receipt->beginOperation($postId, $rows, $site, $mark, $delete);
        return ["pending" => $pending, "error" => $pending === null ? "attribute_receipt_write_failed" : null];
    }

    private function recordAttemptError(int $postId, string $pending, string $error): string {
        if (Indexing_FailureLedger::isSiteErrorCode($error)) {
            return $this->deferAttempt($postId, $pending, $error);
        }
        return $this->receipt->failAttempt($postId, $pending) ? $error : "attribute_receipt_write_failed";
    }

                                                                             
    private function canDeleteUnpublished(int $postId, string $site): bool {
        $fresh = $this->processor->readFreshPost($postId);
        return $fresh !== null && $fresh->post_type === "product"
            && $fresh->post_status !== "publish" && $fresh->post_status !== "auto-draft"
            && !$this->processor->isProtected($fresh) && $this->configurationStillUsable()
            && $this->client->currentSiteId() === $site;
    }

    private function deferAttempt(int $postId, string $pending, string $error): string {
        $deferred = $this->receipt->deferDelete($postId, $pending);
        Indexing_BulkIndexer::requestDrainAndArm($this->config);
        return $deferred ? $error : "attribute_receipt_write_failed";
    }

}

                                                                       
final class Indexing_AttributeReceipt implements Indexing_AttributeReceiptInterface {
    private const ATTEMPT_SECONDS = 600;
    private const LOCAL_RETRY_SECONDS = 600;
    private const RETRY_RUNGS = [600, 7200, 86400];
    private const STRIKES_TO_STOP = 3;
    private const SECONDS_PER_DAY = 86400;

    private Indexing_AttributeStateCodecInterface $codec;

    public function __construct() {
        $this->codec = new Indexing_AttributeStateCodec();
    }

    public function rows(int $postId): ?array {
        global $wpdb;
        if ($postId <= 0 || !Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta)
            || !\method_exists($wpdb, "query") || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $sql = $wpdb->prepare(
            "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s ORDER BY meta_id",
            $postId,
            Indexing_AttributeIndexerInterface::META_VERSION
        );
        if (!\is_string($sql)) {
            return null;
        }
        $count = $wpdb->query($sql);
        if (!\is_int($count) || $count < 0 || !isset($wpdb->last_result) || !\is_array($wpdb->last_result)
            || \count($wpdb->last_result) !== $count || !empty($wpdb->last_error)) {
            return null;
        }
        $rows = [];
        foreach ($wpdb->last_result as $row) {
            if (!\is_object($row) || !isset($row->meta_id) || !\property_exists($row, "meta_value")
                || !\is_numeric($row->meta_id) || (int) $row->meta_id <= 0
                || (!\is_string($row->meta_value) && $row->meta_value !== null)) {
                return null;
            }
            $rows[] = ["id" => (int) $row->meta_id, "value" => $row->meta_value];
        }
        return $rows;
    }

    public function begin(int $postId, ?array $observed = null): ?string {
        $rows = $observed ?? $this->rows($postId);
        if ($rows === null) {
            return null;
        }
        try {
            $pending = "p:" . \time() . ":" . \bin2hex(\random_bytes(16));
        } catch (\Throwable $error) {
            return null;
        }
        return $this->installPending($postId, $rows, $pending);
    }

    public function beginOperation(int $postId, array $rows, string $site, string $mark, bool $delete): ?string {
        $now = \time();
        if ($site === "" || $this->isWaiting($rows, $site, $mark, $now, $delete) || $this->interrupted($rows, $site, $mark, $now) !== null) {
            return null;
        }
        if (\count($rows) > 1) {
            $this->convergeDuplicates($postId, $rows, $site, $mark, $delete);
            return null;
        }
        $data = $this->blankState($site);
        $data["mark"] = $mark;
        $previous = $this->matchingState($rows, $site, $mark, !$delete);
        if ($previous !== null && \in_array($previous["state"], ["d", "u", "r"], true)) {
            $data = $previous["data"];
            $data["mark"] = $mark;
        }
        if ($delete && isset($rows[0]["value"]) && \is_string($rows[0]["value"])) {
            $stored = $this->codec->decode($rows[0]["value"]);
            if ($stored !== null && $stored["data"]["site"] === $data["site"]) {
                $prior = $this->parkedUpsert($stored, $mark);
                if ($prior !== null) {
                    $data["prior"] = $prior;
                }
            }
        }
        try {
            $data["token"] = \bin2hex(\random_bytes(16));
        } catch (\Throwable $error) {
            return null;
        }
        $data["started"] = $now;
        $data["kind"] = $delete ? "delete" : "index";
        $pending = $this->codec->encode("p", $now + self::ATTEMPT_SECONDS, $data);
        return $pending === null ? null : $this->installPending($postId, $rows, $pending);
    }

    private function convergeDuplicates(int $postId, array $rows, string $site, string $mark, bool $delete): void {
        $data = $this->blankState($site);
        $data["mark"] = $mark;
        $hold = 0;
        foreach ($rows as $row) {
            $stored = \is_string($row["value"]) ? $this->codec->decode($row["value"]) : null;
            if ($delete && $stored !== null && $stored["data"]["site"] === $data["site"]) {
                $prior = $this->parkedUpsert($stored, $mark);
                $existing = $data["prior"] ?? null;
                if ($prior !== null && ($existing === null || $this->parkedPriority($prior) > $this->parkedPriority($existing))) {
                    $data["prior"] = $prior;
                }
            }
            $state = $this->matchingState([$row], $site, $mark, !$delete);
            if ($state === null || !\in_array($state["state"], ["d", "u", "p", "r"], true)) {
                continue;
            }
            foreach (["attempts", "strikes", "last", "day"] as $field) {
                $data[$field] = \max($data[$field], $state["data"][$field]);
            }
            $hold = \max($hold, $state["hold"]);
        }
        $debt = $this->codec->encode("d", $hold, $data);
        if ($debt !== null) {
            $this->installObservedValue($postId, $rows, $debt);
        }
    }

                                                                                 
    private function parkedPriority(string $prior): array {
        [, $hold, $attempts, $strikes, $last, $day] = \explode(":", $prior);
        return [(int) $hold, (int) $strikes, (int) $attempts, (int) $last, (int) $day];
    }

    private function parkedUpsert(array $stored, string $deleteMark): ?string {
        $data = $stored["data"];
        if (isset($data["prior"])) {
            return $data["prior"];
        }
        if ($data["mark"] === $deleteMark || !\in_array($stored["state"], ["d", "u", "p", "r"], true)) {
            return null;
        }
        return \implode(":", [$data["mark"], $stored["state"] === "d" ? $stored["hold"] : 0,
            $data["attempts"], $data["strikes"], $data["last"], $data["day"]]);
    }

    public function isWaiting(array $rows, string $site, string $mark, int $now, bool $delete = false): bool {
        $siteHash = \hash("sha256", $site);
        foreach ($rows as $row) {
            $value = $row["value"];
            if (\is_string($value) && \preg_match('/\Ap:([0-9]+):[0-9a-f]{32}\z/', $value, $legacy) === 1
                && (int) $legacy[1] <= $now && $now - (int) $legacy[1] < self::ATTEMPT_SECONDS) {
                return true;
            }
            $state = \is_string($value) ? $this->codec->decode($value) : null;
            if ($state !== null && \in_array($state["state"], ["p", "r"], true) && $state["data"]["site"] === $siteHash
                && $state["data"]["started"] <= $now && $state["hold"] > $now) {
                return true;
            }
        }
        $state = $this->matchingState($rows, $site, $mark, !$delete);
        if ($state === null || ($state["state"] !== "d" && $state["state"] !== "u")) {
            return false;
        }
        return $state["hold"] === Indexing_FailureLedger::STOPPED
            || ($state["hold"] > $now && $state["hold"] <= $now + 2 * self::SECONDS_PER_DAY);
    }

    public function interrupted(array $rows, string $site, string $mark, int $now): ?string {
        $state = $this->matchingState($rows, $site, $mark);
        return $state !== null && $state["state"] === "p" && $state["hold"] <= $now ? $rows[0]["value"] : null;
    }

    private function matchingState(array $rows, string $site, string $mark, bool $legacy = false): ?array {
        if (\count($rows) !== 1 || !\is_string($rows[0]["value"])) {
            return null;
        }
        $state = $this->codec->decode($rows[0]["value"]);
        if ($state === null || $state["data"]["site"] !== \hash("sha256", $site)) {
            return null;
        }
        if ($legacy && isset($state["data"]["prior"])) {
            [$priorMark, $hold, $attempts, $strikes, $last, $day] = \explode(":", $state["data"]["prior"]);
            if ($priorMark !== "" && $priorMark !== $mark) {
                return null;
            }
            $data = $this->blankState($site);
            $data["mark"] = $priorMark;
            $data["attempts"] = (int) $attempts;
            $data["strikes"] = (int) $strikes;
            $data["last"] = (int) $last;
            $data["day"] = (int) $day;
            return ["state" => "d", "hold" => (int) $hold, "data" => $data];
        }
        return $state["data"]["mark"] === $mark
            || ($legacy && $state["state"] === "d" && $state["data"]["mark"] === "") ? $state : null;
    }

    public function adoptLegacy(int $postId, string $site, array $history, int $hold): ?string {
        $rows = $this->rows($postId);
        if ($rows === null || \count($rows) > 1 || $site === "") {
            return null;
        }
        $data = $this->blankState($site);
        $value = $rows[0]["value"] ?? null;
        $existing = \is_string($value) ? $this->codec->decode($value) : null;
        if ($this->isWaiting($rows, $site, "legacy-transfer", \time(), true)) {
            return null;
        }
        $data["attempts"] = $history["a"];
        $data["strikes"] = $history["s"];
        $data["last"] = $history["t"];
        $data["day"] = $history["d"];
        if ($existing !== null && $existing["data"]["site"] === $data["site"]
            && ($existing["state"] === "d" || $existing["state"] === "u")) {
            foreach (["attempts", "strikes", "last", "day"] as $field) {
                $data[$field] = \max($data[$field], $existing["data"][$field]);
            }
            $hold = \max($hold, $existing["hold"]);
        }
        $debt = $this->codec->encode("d", $hold, $data);
                                                                                        
        return $debt !== null && ($debt === $value || $this->installObservedValue($postId, $rows, $debt)) ? $debt : null;
    }

    private function installPending(int $postId, array $rows, string $pending): ?string {
        return $this->installObservedValue($postId, $rows, $pending) ? $pending : null;
    }

    private function installObservedValue(int $postId, array $rows, string $pending): bool {
        global $wpdb;
        if (!\is_object($wpdb) || !isset($wpdb->postmeta) || !\method_exists($wpdb, "insert")) {
            return false;
        }
        if ($rows === [] && $this->rows($postId) !== []) {
            return false;
        }
        $key = Indexing_AttributeIndexerInterface::META_VERSION;
                                                                            
                                                                             
        if ($rows === []) {
            $changed = $wpdb->insert($wpdb->postmeta, ["post_id" => $postId, "meta_key" => $key, "meta_value" => $pending]);
        } else {
            $changed = $this->mutateObserved($postId, $rows[0], $pending);
        }
        $this->expireCaches($postId);
        if ($changed !== 1 && ($rows === [] || $rows[0]["value"] !== $pending || $changed !== 0)) {
            return false;
        }
                                                                          
                                                               
        foreach (\array_slice($rows, 1) as $duplicate) {
            if ($this->mutateObserved($postId, $duplicate, null) === false) {
                $this->expireCaches($postId);
                return false;
            }
        }
        $this->expireCaches($postId);
        $after = $this->rows($postId);
        return $after !== null && \count($after) === 1 && $after[0]["value"] === $pending;
    }

    public function accept(int $postId, string $pending, string $site, string $version): bool {
        return $site !== "" && $version !== "" && $this->pendingBelongsToSite($pending, $site) && $this->replacePending(
            $postId, $pending, $this->acceptedValue($site, $version), true
        );
    }

    public function acceptDeletion(int $postId, string $pending, string $site): bool {
        $state = $this->codec->decode($pending);
        $data = $this->blankState($site);
        if (isset($state["data"]["prior"])) {
            $data["prior"] = $state["data"]["prior"];
        }
        $accepted = $this->codec->encode("c", 0, $data);
        return $site !== "" && ($state === null || $state["data"]["kind"] === "delete")
            && $this->pendingBelongsToSite($pending, $site)
            && $accepted !== null && $this->replacePending($postId, $pending, $accepted, false);
    }

    private function pendingBelongsToSite(string $pending, string $site): bool {
        $state = $this->codec->decode($pending);
        return $state === null || $state["data"]["site"] === \hash("sha256", $site);
    }

    private function replacePending(int $postId, string $pending, string $accepted, bool $invalidateUnconfirmed): bool {
        $rows = $this->rows($postId);
        if ($rows === null || \count($rows) !== 1 || $rows[0]["value"] !== $pending
            || !$this->isPending($pending)) {
            return false;
        }
        $updated = $this->mutateObserved($postId, $rows[0], $accepted);
        $this->expireCaches($postId);
        $after = $this->rows($postId);
        if ($updated === 1 && $after !== null && \count($after) === 1
            && $after[0]["id"] === $rows[0]["id"] && $after[0]["value"] === $accepted) {
            return true;
        }
                                                                      
        if ($updated === 1 && $invalidateUnconfirmed) {
            $this->invalidateObserved($postId, ["id" => $rows[0]["id"], "value" => $accepted]);
        }
        return false;
    }

    public function deferDelete(int $postId, string $pending): bool {
        $state = $this->codec->decode($pending);
        if ($state !== null && $state["state"] === "p") {
            return $this->finishWithDebt($postId, $pending, "u", \time() + self::LOCAL_RETRY_SECONDS, $state["data"]);
        }
        if (\preg_match('/\\Ap:([0-9]+):([0-9a-f]{32})\\z/', $pending, $parts) !== 1) {
            return false;
        }
        return $this->replacePending($postId, $pending, "d:" . $parts[1] . ":" . $parts[2], false);
    }

    public function failAttempt(int $postId, string $pending): bool {
        $state = $this->codec->decode($pending);
        if ($state === null || $state["state"] !== "p") {
            return false;
        }
        $data = $state["data"];
        $now = \time();
        $today = \intdiv($now, self::SECONDS_PER_DAY);
        $accepted = \get_option(Indexing_FailureLedger::OPTION_LAST_ACCEPTED);
        $accepted = \is_string($accepted) && \ctype_digit($accepted) ? (int) $accepted : 0;
        $released = \get_option(Indexing_FailureLedger::OPTION_RELEASED_AT);
        $released = \is_string($released) && \ctype_digit($released) ? (int) $released : 0;
        $contrast = $data["attempts"] > 0 && $accepted > $data["last"] && $accepted > $released;
        $stopped = false;
        if ($data["kind"] === "index" && $contrast) {
            if ($data["strikes"] < self::STRIKES_TO_STOP && $data["day"] !== $today) {
                $data["strikes"]++;
                $data["day"] = $today;
            }
            $stopped = $data["strikes"] >= self::STRIKES_TO_STOP;
        }
        $data["attempts"] = \min($data["attempts"] + 1, 999999999999);
        $data["last"] = $data["started"];
        $rung = self::RETRY_RUNGS[\min($data["attempts"], \count(self::RETRY_RUNGS)) - 1];
        $hold = $stopped ? Indexing_FailureLedger::STOPPED : $now + $rung;
        return $this->finishWithDebt($postId, $pending, "d", $hold, $data);
    }

    private function finishWithDebt(int $postId, string $pending, string $state, int $hold, array $data): bool {
        $data["token"] = "";
        $data["started"] = 0;
        $data["kind"] = "";
        $debt = $this->codec->encode($state, $hold, $data);
        return $debt !== null && $this->replacePending($postId, $pending, $debt, false);
    }

    private function isPending(string $value): bool {
        return \preg_match('/\\Ap:[0-9]+:[0-9a-f]{32}\\z/', $value) === 1
            || ($this->codec->decode($value)["state"] ?? null) === "p";
    }

    private function blankState(string $site): array {
        return [
            "site" => \hash("sha256", $site), "version" => "", "mark" => "", "attempts" => 0,
            "strikes" => 0, "last" => 0, "day" => 0, "token" => "", "started" => 0, "kind" => "",
        ];
    }

    public function acceptedValue(string $site, string $version): string {
        return "a:" . \hash("sha256", $site) . ":" . $version;
    }

    public function deletionValue(string $site): string {
        return $this->codec->encode("c", 0, $this->blankState($site)) ?? "";
    }

    public function deletionCurrent(array $rows, string $site): bool {
        if ($site === "" || \count($rows) !== 1 || !\is_string($rows[0]["value"])) {
            return false;
        }
        $state = $this->codec->decode($rows[0]["value"]);
        return $state !== null && $state["state"] === "c" && $state["data"]["site"] === \hash("sha256", $site);
    }

    public function currentForSite(array $rows, string $site): bool {
        if ($site === "" || \count($rows) !== 1 || !isset($rows[0]["value"]) || !\is_string($rows[0]["value"])) {
            return false;
        }
        return \preg_match("/\\Aa:" . \hash("sha256", $site) . ":[0-9a-f]{64}\\z/", $rows[0]["value"]) === 1;
    }

    public function reconcileSource(int $postId, array $row, string $site, string $version): bool {
        $value = $row["value"];
        if ($value === $this->acceptedValue($site, $version)) {
            return true;
        }
        $state = \is_string($value) ? $this->codec->decode($value) : null;
        if ($state === null || $state["data"]["site"] !== \hash("sha256", $site)) {
            return $this->invalidateObserved($postId, $row);
        }
        $mark = \substr($version, 0, 16);
        $oldMark = isset($state["data"]["prior"])
            ? \explode(":", $state["data"]["prior"], 2)[0] : $state["data"]["mark"];
        if ($oldMark === "" || $oldMark === $mark) {
            return true;
        }
        if (\in_array($state["state"], ["p", "r"], true)) {
            return $this->invalidateObserved($postId, $row);
        }
                                                                               
                                                                                
        $data = $this->blankState($site);
        $data["mark"] = $mark;
        $replacement = $this->codec->encode("d", 0, $data);
        if ($replacement === null) {
            return false;
        }
        $changed = $this->mutateObserved($postId, $row, $replacement);
        $this->expireCaches($postId);
        return $changed !== false;
    }

    public function deferUnreadable(int $postId, array $rows, string $site): bool {
        if (\count($rows) > 1 || $site === "") {
            return false;
        }
        $data = $this->blankState($site);
        $value = $rows[0]["value"] ?? null;
        $state = \is_string($value) ? $this->codec->decode($value) : null;
        if ($state !== null && $state["data"]["site"] === $data["site"]) {
            if (\in_array($state["state"], ["p", "r"], true) || $state["hold"] > \time()) {
                return true;
            }
            $data = $state["data"];
        } elseif ($this->currentForSite($rows, $site)) {
            return true;
        }
        $debt = $this->codec->encode("u", \time() + self::LOCAL_RETRY_SECONDS, $data);
        return $debt !== null && $this->installObservedValue($postId, $rows, $debt);
    }

    public function sourceReadDeferred(array $rows, string $site, int $now): bool {
        if (\count($rows) !== 1 || !\is_string($rows[0]["value"])) {
            return false;
        }
        $state = $this->codec->decode($rows[0]["value"]);
        return $state !== null && $state["state"] === "u" && $state["data"]["site"] === \hash("sha256", $site)
            && $state["hold"] > $now && $state["hold"] <= $now + self::LOCAL_RETRY_SECONDS;
    }

                                                                            
    public function invalidateObserved(int $postId, array $row): bool {
        if (!isset($row["id"]) || !\array_key_exists("value", $row) || !\is_int($row["id"])
            || ($row["value"] !== null && !\is_string($row["value"]))) {
            return false;
        }
        $state = \is_string($row["value"]) ? $this->codec->decode($row["value"]) : null;
        if ($state !== null && \in_array($state["state"], ["d", "u", "r"], true)) {
            return true;
        }
        if ($state !== null && $state["state"] === "p") {
                                                                            
                                                                             
            $repair = $this->codec->encode("r", $state["hold"], $state["data"]);
            if ($repair === null) {
                return false;
            }
            $changed = $this->mutateObserved($postId, $row, $repair);
            $this->expireCaches($postId);
            return $changed !== false;
        }
        if ($state !== null && $state["state"] === "c") {
            $debt = $this->codec->encode("d", 0, $state["data"]);
            if ($debt === null) {
                return false;
            }
            $changed = $this->mutateObserved($postId, $row, $debt);
            $this->expireCaches($postId);
            return $changed !== false;
        }
        try {
            $deferred = "d:" . \time() . ":" . \bin2hex(\random_bytes(16));
        } catch (\Throwable $error) {
            return false;
        }
        $updated = $this->mutateObserved($postId, $row, $deferred);
        $this->expireCaches($postId);
        return $updated !== false;
    }

    public function removeObserved(int $postId, array $row): bool {
        $changed = $this->mutateObserved($postId, $row, null);
        $this->expireCaches($postId);
        return $changed !== false;
    }

    public function releaseStops(): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta)
            || !\method_exists($wpdb, "query") || !\method_exists($wpdb, "prepare")) {
            return false;
        }
        $now = \time();
        $limit = $now + 2 * self::SECONDS_PER_DAY;
        $stop = Indexing_FailureLedger::STOPPED;
        $deadline = "CAST(SUBSTRING(meta_value, 6, 12) AS UNSIGNED)";
        $parked = "CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(SUBSTRING_INDEX(meta_value, ',\"prior\":\"', -1), ':', 2), ':', -1) AS UNSIGNED)";
        $sql = $wpdb->prepare(
            "SELECT meta_id, post_id, meta_value FROM %i WHERE meta_key = %s
             AND (((meta_value LIKE %s OR meta_value LIKE %s) AND ({$deadline} = %d OR {$deadline} BETWEEN %d AND %d))
                  OR (meta_value LIKE %s AND ({$parked} = %d OR {$parked} BETWEEN %d AND %d)))",
            $wpdb->postmeta,
            Indexing_AttributeIndexerInterface::META_VERSION,
            "v4:d:%",
            "v4:u:%",
            $stop, $now + 1, $limit,
            '%,"prior":"%',
            $stop, $now + 1, $limit
        );
        if (!\is_string($sql)) {
            return false;
        }
        $count = $wpdb->query($sql);
        if (!\is_int($count) || !isset($wpdb->last_result) || !\is_array($wpdb->last_result)
            || \count($wpdb->last_result) !== $count || !empty($wpdb->last_error)) {
            return false;
        }
                                                                         
                                                                      
        $observed = $wpdb->last_result;
        $ok = true;
        foreach ($observed as $row) {
            if (!\is_object($row) || !isset($row->meta_id, $row->post_id, $row->meta_value) || !\is_string($row->meta_value)) {
                $ok = false;
                continue;
            }
            $state = $this->codec->decode($row->meta_value);
            if ($state === null) {
                continue;
            }
            $changed = false;
            if (isset($state["data"]["prior"])) {
                $prior = \explode(":", $state["data"]["prior"]);
                if ($this->releasableHold((int) $prior[1], $now)) {
                    $prior[1] = "0";
                    $state["data"]["prior"] = \implode(":", $prior);
                    $changed = true;
                }
            }
            if (\in_array($state["state"], ["d", "u"], true) && $this->releasableHold($state["hold"], $now)) {
                $state["hold"] = 0;
                $changed = true;
            }
            if (!$changed) {
                continue;
            }
                                                                                
            if (\in_array($state["state"], ["p", "r"], true)) {
                $ok = false;
                continue;
            }
            $updated = $this->codec->encode($state["state"], $state["hold"], $state["data"]);
            if ($updated === null || $this->mutateObserved(
                (int) $row->post_id, ["id" => (int) $row->meta_id, "value" => $row->meta_value], $updated
            ) !== 1) {
                $ok = false;
            }
            $this->expireCaches((int) $row->post_id);
        }
        return $ok;
    }

    private function releasableHold(int $hold, int $now): bool {
        return $hold === Indexing_FailureLedger::STOPPED || ($hold > $now && $hold <= $now + 2 * self::SECONDS_PER_DAY);
    }

                                                     
    private function mutateObserved(int $postId, array $row, ?string $replacement): int|false {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta)
            || !\method_exists($wpdb, "prepare") || !\method_exists($wpdb, "query")) {
            return false;
        }
                                                                            
                                                                             
        $statement = $replacement === null ? "DELETE FROM %i" : "UPDATE %i SET meta_value = %s";
        $args = [$wpdb->postmeta];
        if ($replacement !== null) {
            $args[] = $replacement;
        }
        \array_push($args, $row["id"], $postId, Indexing_AttributeIndexerInterface::META_VERSION);
        $predicate = "meta_value IS NULL";
        if ($row["value"] !== null) {
            $predicate = "BINARY meta_value = BINARY %s";
            $args[] = $row["value"];
        }
        $sql = $wpdb->prepare($statement . " WHERE meta_id = %d AND post_id = %d AND meta_key = %s AND " . $predicate, $args);
        if (!\is_string($sql)) {
            return false;
        }
        $changed = $wpdb->query($sql);
        return \is_int($changed) ? $changed : false;
    }

    public function ensureOwed(int $postId): bool {
        $rows = $this->rows($postId);
        if ($rows === null) {
            return false;
        }
        if ($rows === []) {
            $pending = $this->begin($postId);
            return $pending !== null && $this->deferDelete($postId, $pending);
        }
        $marked = true;
        foreach ($rows as $row) {
            if (!$this->invalidateObserved($postId, $row)) {
                $marked = false;
            }
        }
        return $marked;
    }

    private function expireCaches(int $postId): void {
        \wp_cache_delete($postId, "post_meta");
        \wp_cache_set_posts_last_changed();
    }
}

                                                                          
final class Indexing_AttributeStateCodec implements Indexing_AttributeStateCodecInterface {
    private const PREFIX = "v4:";
    private const MAX_HOLD = 999999999999;
    private const STATES = ["a", "c", "p", "d", "u", "r"];
    private const KEYS = ["site", "version", "mark", "attempts", "strikes", "last", "day", "token", "started", "kind"];

    public function encode(string $state, int $hold, array $data): ?string {
        if (!$this->valid($state, $hold, $data)) {
            return null;
        }
        $canonical = \array_replace(\array_fill_keys(self::KEYS, ""), $data);
        $json = \json_encode($canonical);
        if (!\is_string($json)) {
            return null;
        }
        return self::PREFIX . $state . ":" . \sprintf("%012d", $hold) . ":" . $json;
    }

    public function decode(string $value): ?array {
        if (\preg_match('/\Av4:([acpdur]):([0-9]{12}):(.*)\z/s', $value, $parts) !== 1) {
            return null;
        }
        $data = \json_decode($parts[3], true);
        $hold = (int) $parts[2];
                                                                            
                                                                             
        if (!\is_array($data) || $this->encode($parts[1], $hold, $data) !== $value) {
            return null;
        }
        return ["state" => $parts[1], "hold" => $hold, "data" => $data];
    }

    private function valid(string $state, int $hold, array $data): bool {
        if (!\in_array($state, self::STATES, true) || $hold < 0 || $hold > self::MAX_HOLD
            || \count($data) !== \count(self::KEYS) + (\array_key_exists("prior", $data) ? 1 : 0)) {
            return false;
        }
        foreach (self::KEYS as $key) {
            if (!\array_key_exists($key, $data)) {
                return false;
            }
        }
        if (\array_key_exists("prior", $data) && (!\is_string($data["prior"])
            || \preg_match('/\A' . self::priorPattern() . '\z/', $data["prior"]) !== 1)) {
            return false;
        }
        foreach (["attempts", "strikes", "last", "day", "started"] as $key) {
            if (!\is_int($data[$key]) || $data[$key] < 0 || $data[$key] > self::MAX_HOLD) {
                return false;
            }
        }
        if (!$this->hexOrEmpty($data["site"], 64) || !$this->hexOrEmpty($data["version"], 64)
            || !$this->hexOrEmpty($data["mark"], 16) || !$this->hexOrEmpty($data["token"], 32)
            || !\is_string($data["kind"]) || !\in_array($data["kind"], ["", "index", "delete"], true)) {
            return false;
        }
        if ($state === "p" || $state === "r") {
            return $data["site"] !== "" && $data["token"] !== "" && $data["started"] > 0
                && $data["kind"] !== "";
        }
        if ($data["token"] !== "" || $data["started"] !== 0 || $data["kind"] !== "") {
            return false;
        }
        if ($state === "a") {
            return $hold === 0 && $data["site"] !== "" && $data["version"] !== "";
        }
        if ($state === "c") {
                                                                           
                                                                               
            return $hold === 0 && $data["site"] !== "" && $data["version"] === "" && $data["mark"] === ""
                && $data["attempts"] === 0 && $data["strikes"] === 0 && $data["last"] === 0 && $data["day"] === 0;
        }
        return true;
    }

    private function hexOrEmpty(mixed $value, int $length): bool {
        return \is_string($value) && ($value === ""
            || (\strlen($value) === $length && \preg_match('/\A[0-9a-f]+\z/', $value) === 1));
    }

                                                                       
    public static function heldPattern(string $siteHash): string {
        $number = '(0|[1-9][0-9]{0,11})';
        $history = ',"attempts":' . $number . ',"strikes":' . $number . ',"last":' . $number . ',"day":' . $number;
        $site = '[{]"site":"' . $siteHash . '","version":"([0-9a-f]{64})?","mark":"([0-9a-f]{16})?"';
        $prior = '(,"prior":"' . self::priorPattern() . '")?';
        $debt = '[du]:[0-9]{12}:' . $site . $history . ',"token":"","started":0,"kind":""' . $prior . '[}]';
        $pending = '[pr]:[0-9]{12}:' . $site . $history
            . ',"token":"[0-9a-f]{32}","started":[1-9][0-9]{0,11},"kind":"(index|delete)"' . $prior . '[}]';
        return '^v4:(' . $debt . '|' . $pending . ')$';
    }

    public static function deletionPattern(string $withoutPrior): string {
        return '^' . \substr($withoutPrior, 0, -1) . '(,"prior":"' . self::priorPattern() . '")?[}]$';
    }

    private static function priorPattern(): string {
        return '([0-9a-f]{16})?(:([0-9]|[1-9][0-9]{1,11})){5}';
    }
}

                                                
final class Indexing_BatchReport implements Indexing_BatchReportInterface {
    private int $processed;
    private int $failed;
    private bool $pausedByPurge;
    private ?string $lastErrorCode;

    public function __construct(int $processed, int $failed, bool $pausedByPurge, ?string $lastErrorCode) {
        $this->processed = $processed;
        $this->failed = $failed;
        $this->pausedByPurge = $pausedByPurge;
        $this->lastErrorCode = $lastErrorCode;
    }

    public function processed(): int {
        return $this->processed;
    }

    public function failed(): int {
        return $this->failed;
    }

    public function isPausedByPurge(): bool {
        return $this->pausedByPurge;
    }

    public function lastErrorCode(): ?string {
        return $this->lastErrorCode;
    }
}

   
                                             
   
final class Indexing_BulkIndexer implements Indexing_ReportingBulkIndexerInterface {
    private const BATCH_SIZE = 20;
    private const STALE_THRESHOLD_SECONDS = 300;
    private const OPTION_LAST_BATCH_RUN = "sole_engine_index_last_batch_run";
    private const OPTION_BULK_INDEX_NEEDED = "sole_engine_bulk_index_needed";
                                                                              
                               
    private const BATCH_CONSECUTIVE_FAILURE_LIMIT = 3;
    private const OPTION_DRAIN_MIGRATION = "sole_engine_drain_migration";
                                                                               
    private const DRAIN_MIGRATION_CURRENT = "2";
    private const ATTRIBUTE_SCAN_VERSION = "3";
    private const ATTRIBUTE_SCAN_BATCH = 100;
    private const ATTRIBUTE_DIRECT_SLOTS = 2;
    private const ATTRIBUTE_CLEAN_SCAN_INTERVAL = 86400;
    private const ATTRIBUTE_POLL_INTERVAL = 3600;
                                                                         
                                                                              
    private const QUERY_VAR_PASS = "sole_engine_ledger_pass";
    private const QUERY_VAR_EXCLUDE = "sole_engine_exclude_ids";
    private const PASS_FRESH = 1;
    private const PASS_RETRY = 2;
                                                               
    private const RETRY_SLOTS = 5;
                                                                      
    private const COUNT_PENDING = "pending";
    private const COUNT_DUE = "due";
    private const COUNT_WAITING = "waiting";
    private const COUNT_STOPPED = "stopped";
    private const OPTION_WITHDRAWAL_OFFSET = "sole_engine_bulk_withdrawal_offset";
                                                                       
    private const QUERY_VAR_UNPROTECTED = "sole_engine_unprotected_only";
    private const OPTION_LOCKOUT_SEEN = "sole_engine_purge_lockout_seen";

    private Indexing_ContentRecordsInterface $processor;
    private Indexing_EmbeddingsClientInterface $client;
    private Config_StoreInterface $configStore;
    private Diagnostics_StoreInterface $diagnostics;
    private Indexing_FailureLedgerInterface $ledger;
    private Indexing_AttributeReceiptInterface $attributeReceipt;
    private Indexing_WooAttributesInterface $attributeSource;
    private Indexing_AttributeIndexerInterface $attributeIndexer;
    private ?Indexing_InitialObservation $initialObservation;
    private bool $lastReindexCleared = false;

                                                                              
                                                                    
    private function attributeOwedSql(string $postsAlias): ?string {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $site = $this->client->currentSiteId();
        if ($site === "") {
            return null;
        }
        $prefix = "a:" . \hash("sha256", $site) . ":";
        $sql = $wpdb->prepare(
            "NOT ((SELECT COUNT(*) FROM {$wpdb->postmeta} ar WHERE ar.post_id = {$postsAlias}.ID AND ar.meta_key = %s) = 1
                AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} ac WHERE ac.post_id = {$postsAlias}.ID
                    AND ac.meta_key = %s AND ac.meta_value LIKE %s AND CHAR_LENGTH(ac.meta_value) = %d
                    AND ac.meta_value REGEXP %s AND BINARY ac.meta_value = BINARY LOWER(ac.meta_value)))",
            Indexing_AttributeIndexerInterface::META_VERSION,
            Indexing_AttributeIndexerInterface::META_VERSION,
            $prefix . "%",
            \strlen($prefix) + 64,
            "^" . $prefix . "[0-9a-f]{64}$"
        );
        return \is_string($sql) ? $sql : null;
    }

    private function attributeHoldSql(string $postsAlias, bool $stopped, bool $delete = false): ?string {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $site = $this->client->currentSiteId();
        if ($site === "") {
            return null;
        }
        $now = \time();
        $deadline = "CAST(SUBSTRING(ah.meta_value, 6, 12) AS UNSIGNED)";
        $pending = "SUBSTRING(ah.meta_value, 4, 1) IN ('p', 'r')";
        $started = "CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(ah.meta_value, ',\"started\":', -1), ',\"kind\":', 1) AS UNSIGNED)";
        $sameMark = $delete
            ? "AND SUBSTRING_INDEX(SUBSTRING_INDEX(ah.meta_value, ',\"mark\":\"', -1), '\"', 1)
                = LEFT(SHA2(CONCAT('unpublished:', {$postsAlias}.ID), 256), 16)"
            : "";
        $stop = Indexing_FailureLedger::STOPPED;
        $limit = $now + 172800;
        $pattern = Indexing_AttributeStateCodec::heldPattern(\hash("sha256", $site));
        if (!$delete) {
            $parked = "LOCATE(',\"prior\":\"', ah.meta_value) > 0";
            $parkedHold = "CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(ah.meta_value, ',\"prior\":\"', -1), ':', 2)
                AS CHAR)";
            $deadline = "(CASE WHEN {$parked} AND NOT ({$pending})
                THEN CAST(SUBSTRING_INDEX({$parkedHold}, ':', -1) AS UNSIGNED) ELSE {$deadline} END)";
            $complete = Indexing_AttributeStateCodec::deletionPattern($this->attributeReceipt->deletionValue($site));
            $pattern = "(" . $pattern . "|" . $complete . ")";
        }
        $condition = $stopped
            ? "NOT ({$pending}) AND {$deadline} = {$stop}"
            : "({$pending} AND {$started} <= {$now} AND {$deadline} > {$now})
                OR (NOT ({$pending}) AND {$deadline} > {$now} AND {$deadline} <= {$limit} {$sameMark})";
        $sql = $wpdb->prepare(
            "((SELECT COUNT(*) FROM {$wpdb->postmeta} ar WHERE ar.post_id = {$postsAlias}.ID AND ar.meta_key = %s) = 1
            AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} ah WHERE ah.post_id = {$postsAlias}.ID
                AND ah.meta_key = %s AND ah.meta_value REGEXP %s
                AND RIGHT(ah.meta_value, 1) = '}'
                AND BINARY ah.meta_value = BINARY LOWER(ah.meta_value) AND ({$condition})))",
            Indexing_AttributeIndexerInterface::META_VERSION,
            Indexing_AttributeIndexerInterface::META_VERSION,
            $pattern
        );
        return \is_string($sql) ? $sql : null;
    }

    private function productAttributesOwed(\WP_Post $post): bool {
        if ($post->post_type !== "product" || !\function_exists("wc_get_product")) {
            return false;
        }
        $rows = $this->attributeReceipt->rows($post->ID);
        return $rows === null || !$this->attributeReceipt->currentForSite($rows, $this->client->currentSiteId());
    }

    private function attributePendingSince(array $rows): ?int {
        $latest = null;
        foreach ($rows as $row) {
            $value = $row["value"] ?? null;
            if (\is_string($value) && \preg_match('/\\Ap:([0-9]+):[0-9a-f]{32}\\z/', $value, $match) === 1) {
                $latest = \max($latest ?? 0, (int) $match[1]);
            }
        }
        return $latest;
    }

    private function attributeOnlyFailureSql(string $alias): ?string {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $pattern = '^[{]"a":[0-9]+,"s":[0-9]+,"t":[0-9]+,"d":[0-9]+,"m":"[0-9a-f]{16}","k":2[}]$';
        $sql = $wpdb->prepare(
            "EXISTS (SELECT 1 FROM {$wpdb->postmeta} af WHERE af.post_id = {$alias}.ID AND af.meta_key = %s AND af.meta_value REGEXP %s)",
            Indexing_ContentProcessor::META_FAILURES, $pattern
        );
        return \is_string($sql) ? $sql : null;
    }


    public function __construct(
        Indexing_ContentRecordsInterface $processor,
        Indexing_EmbeddingsClientInterface $client,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics,
        ?Indexing_FailureLedgerInterface $ledger = null,
        ?Indexing_AttributeReceiptInterface $attributeReceipt = null,
        ?Indexing_WooAttributesInterface $attributeSource = null,
        ?Indexing_AttributeIndexerInterface $attributeIndexer = null,
        ?Indexing_InitialObservation $initialObservation = null
    ) {
        $this->processor = $processor;
        $this->client = $client;
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
        $this->ledger = $ledger ?? new Indexing_FailureLedger($processor);
        $this->attributeReceipt = $attributeReceipt ?? new Indexing_AttributeReceipt();
        $this->attributeSource = $attributeSource ?? new Indexing_WooAttributes($processor);
        $this->attributeIndexer = $attributeIndexer ?? new Indexing_AttributeIndexer($processor, $this->attributeSource, $client, $configStore, $this->attributeReceipt);
        $this->initialObservation = $initialObservation;
    }

    public function maybeSchedule(): void {
                                                                         
                                                                            
                                                                   
                                                                               
                                                                            
                                 
        if (!self::configurationIsUsable($this->configStore)) {
            $this->unschedule();
            return;
        }
                                                                           
                                                                       
                                                                      
                                                                               
                                                              
        if ($this->countPendingPosts() === 0 && $this->countOwedWithdrawals() === 0 && !self::attributeScanPending()) {
            $this->initialObservation?->observe($this->ledger, false);
            $this->unschedule();
            self::clearDrainOwed();
            return;
        }
                                                                             
                                                                              
                                                                           
                                                                                
                                                  
        self::requestDrain();
        if (!\wp_next_scheduled(self::CRON_HOOK)) {
            \wp_schedule_event(\time(), "sole_engine_every_minute", self::CRON_HOOK);
        }
        $this->initialObservation?->observe($this->ledger, false);
    }

       
                                                                   
      
                                                                             
                                                                             
                                                                 
                                                              
      
                                                                           
                                                                               
                                                  
       
    public static function requestDrain(): void {
                                                                                
                                                                         
                                                                             
                                                          
        if (!self::drainIsOwed()) {
            self::markDrainOwed();
        }
    }

       
                                                                              
                                                                
       
    public static function requestDrainAndArm(Config_StoreInterface $configStore): void {
        self::requestDrain();
        self::arm($configStore);
    }

       
                                                                         
                                           
      
                                                                               
                                                                             
                                           
       
    public static function drainIsOwed(): bool {
        $value = \get_option(self::OPTION_BULK_INDEX_NEEDED);
        return \is_string($value) && $value !== "" && $value !== "0";
    }

       
                                                                           
      
                                                                               
                                                                                
                                                                           
                                                                                 
                                                                              
                                                  
      
                                                                              
                                                                                 
                                             
       
    private static function drainOwedSince(): ?int {
        $value = \get_option(self::OPTION_BULK_INDEX_NEEDED);
        if (!\is_string($value) || $value === "" || $value === "0" || $value === "1") {
            return null;
        }
        $at = (int) $value;
        return $at > 0 ? $at : null;
    }

    private static function markDrainOwed(): void {
        \update_option(self::OPTION_BULK_INDEX_NEEDED, (string) \time(), true);
    }

       
                                                                            
      
                                                                                
                                            
      
                                                                               
                                                                                
                                                                               
                         
       
    public static function configurationIsUsable(Config_StoreInterface $configStore): bool {
        return $configStore->isSemanticEnabled()
            && $configStore->getEndpoint() !== null
            && $configStore->getUserKey() !== null;
    }

       
                                                                              
                                                                          
                             
      
                                                                         
                                                                              
                                                                              
                                            
      
                                                                              
                                                                               
                                                                       
                                                                             
                                                                        
      
                                                                               
                                                                                
                                                                                
      
                                                                             
                                                       
                                                                            
                                                                        
                                                                               
                                                                               
                                                                           
                                                     
      
                                                                          
                                                                               
                                                                               
                                                                                
                                                                              
       
       
                                                                                
      
                                                                             
                                                                               
                                                        
      
                                                                               
                                                                           
                                                                             
                                            
                                                                          
      
                                                                                
                                               
      
                                                                           
                                                                               
                                                                                
                                                                                
                                                       
       
    public static function recordPurgeLockoutOnce(Diagnostics_StoreInterface $diagnostics): void {
        $successMark = $diagnostics->getLastSuccess() ?? "";
        if (\get_option(self::OPTION_LOCKOUT_SEEN) === $successMark) {
            return;
        }
        \update_option(self::OPTION_LOCKOUT_SEEN, $successMark, false);
        $diagnostics->recordError(
            "site_purging",
            "the engine namespace is locked by a site purge; indexing is paused and resumes "
                . "automatically once the lockout lifts",
            \gmdate("c")
        );
    }

    public static function seedBootOptions(): void {
                                                                             
                                                                             
                                                              
                                                                        
                                                                                
                                                      
          
                                                                              
                                                                               
                                                                                   
                                                                                 
                                                                            
                                                              
          
                                                                                
                                                                               
                                   
        if (\get_option(self::OPTION_BULK_INDEX_NEEDED) === false) {
            \update_option(self::OPTION_BULK_INDEX_NEEDED, "0", true);
        }
                                                                             
                                                                              
                                                          
                                                                          
                                                                               
                                                                   
                                                                        
                                                                           
                         
        foreach (["sole_engine_semantic_enabled", "sole_engine_debug_mode", "sole_engine_user_key", "sole_engine_endpoint"] as $name) {
            if (\get_option($name) === false) {
                \update_option($name, "", true);
            }
        }
    }

    private static function clearDrainOwed(): void {
        \update_option(self::OPTION_BULK_INDEX_NEEDED, "0", true);
    }

       
                                                                               
                                                                           
                                                  
       
    private function readOffset(string $option): int {
        $value = \get_option($option);
        if (!\is_string($value) || $value === "") {
            return 0;
        }
        $offset = (int) $value;
        return $offset > 0 ? $offset : 0;
    }

    private function advanceOffset(string $option, int $by): void {
        if ($by < 1) {
            return;
        }
        \update_option($option, (string) ($this->readOffset($option) + $by), false);
    }

    private static function clearOffset(string $option): void {
        \update_option($option, "0", false);
    }

       
                                                                     
      
                                                                              
                                                               
                                                                                  
                                                                              
                                                                             
                                                                            
                              
      
                                                                                
                                                                          
                                                                          
      
                                                                               
                                                               
                                                                                
                                                                           
             
      
                                                                                
                                                                     
      
                                                                             
                                                                               
                                                                               
                                                                            
       
    public static function requestUpgradeDrainOnce(Config_StoreInterface $configStore): void {
        $state = \get_option(self::OPTION_DRAIN_MIGRATION);
        if (\is_string($state) && self::scanMarker($state) === self::ATTRIBUTE_SCAN_VERSION . ":inactive"
            && \class_exists("WooCommerce")) {
            self::requestAttributeDiscovery($configStore);
            return;
        }
        if (\class_exists("WooCommerce") || (\is_string($state) && \str_starts_with($state, self::ATTRIBUTE_SCAN_VERSION . ":"))) {
            if (\is_string($state) && \str_starts_with($state, self::ATTRIBUTE_SCAN_VERSION . ":")) {
                if (\str_contains($state, ":scan:")) {
                    self::requestDrainAndArm($configStore);
                }
            } elseif (self::configurationIsUsable($configStore)) {
                self::requestAttributeDiscovery($configStore);
            }
            return;
        }
        if ($state === self::DRAIN_MIGRATION_CURRENT) {
            return;
        }
        if ($state === "0" && self::configurationIsUsable($configStore)) {
                                                                           
                                                                      
            self::requestDrain();
            \update_option(self::OPTION_DRAIN_MIGRATION, self::ATTRIBUTE_SCAN_VERSION . ":inactive", true);
            return;
        }
        if ($state !== "0") {
            \update_option(self::OPTION_DRAIN_MIGRATION, "0", true);
        }
        if (!self::configurationIsUsable($configStore)) {
            return;
        }
        self::requestDrain();
        \update_option(self::OPTION_DRAIN_MIGRATION, self::DRAIN_MIGRATION_CURRENT, true);
    }

                                                                              
                                                      
    private static function readAttributeScanState(): ?string {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->options)
            || !\method_exists($wpdb, "query") || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $sql = $wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", self::OPTION_DRAIN_MIGRATION);
        if (!\is_string($sql)) {
            return null;
        }
        $count = $wpdb->query($sql);
        if (!\is_int($count) || $count < 0 || $count > 1 || !isset($wpdb->last_result)
            || !\is_array($wpdb->last_result) || \count($wpdb->last_result) !== $count || !empty($wpdb->last_error)) {
            return null;
        }
        if ($count === 0) {
            return "";
        }
        $row = $wpdb->last_result[0];
        return \is_object($row) && isset($row->option_value) && \is_string($row->option_value) ? $row->option_value : null;
    }

    public static function requestAttributeDiscovery(Config_StoreInterface $configStore, bool $periodic = false): void {
        if (!\class_exists("WooCommerce") && !$periodic) {
            return;
        }
        if (!\class_exists("WooCommerce")) {
            if ((new Indexing_ContentProcessor())->metaKeyMayRemain(Indexing_AttributeIndexerInterface::META_VERSION)) {
                $state = self::readAttributeScanState();
                if ($state !== null && !\str_starts_with($state, self::ATTRIBUTE_SCAN_VERSION . ":")
                    && self::scanMarker($state) !== "0") {
                    if ($state === "" && \function_exists("add_option")) {
                        \add_option(self::OPTION_DRAIN_MIGRATION, "0", "", true);
                    } else {
                        self::changeScanMarker($state, "0" . self::scanCursorSuffix($state));
                    }
                }
                self::requestDrainAndArm($configStore);
            }
            return;
        }
        $state = self::readAttributeScanState();
        if ($state === null) {
            self::requestDrainAndArm($configStore);
            return;
        }
        $home = \function_exists("home_url") ? \home_url() : "";
        $site = (new Engine_SiteIdResolver())->resolve(\is_string($home) ? $home : "");
        if ($site === "") {
            self::requestDrainAndArm($configStore);
            return;
        }
        $prefix = self::ATTRIBUTE_SCAN_VERSION . ":" . \hash("sha256", $site) . ":";
        if (\str_starts_with($state, $prefix . "scan:")) {
            self::requestDrainAndArm($configStore);
            return;
        }
        if (\preg_match('/\A' . \preg_quote($prefix, '/') . 'done:([0-9]+)\z/', self::scanMarker($state), $done) === 1
            && (!$periodic || \time() - (int) $done[1] < self::ATTRIBUTE_CLEAN_SCAN_INTERVAL)) {
            return;
        }
        self::requestAttributeScan($configStore, $site);
    }

    public static function requestAttributeScan(Config_StoreInterface $configStore, string $site): void {
        if ($site === "") {
            \update_option(self::OPTION_DRAIN_MIGRATION, "0", true);
            self::requestDrainAndArm($configStore);
            return;
        }
        try {
            $token = \bin2hex(\random_bytes(8));
        } catch (\Throwable $error) {
            \update_option(self::OPTION_DRAIN_MIGRATION, "0", true);
            self::requestDrainAndArm($configStore);
            return;
        }
        $prefix = self::ATTRIBUTE_SCAN_VERSION . ":" . \hash("sha256", $site) . ":scan:";
        self::requestDrainAndArm($configStore);
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $current = self::readAttributeScanState();
            if ($current === null) {
                break;
            }
            $cursor = "0";
            $dirty = "";
            if (\preg_match('/\A' . \preg_quote($prefix, '/') . '[0-9a-f]{16}:([0-9]+)(?::dirty)?(?::faults)?\z/', self::scanMarker($current), $parts) === 1) {
                                                                                
                $cursor = $parts[1];
                $dirty = ":dirty";
            }
            $marker = $prefix . $token . ":" . $cursor . $dirty . self::scanCursorSuffix($current);
            if ($current === "" && \function_exists("add_option")) {
                if (\add_option(self::OPTION_DRAIN_MIGRATION, $marker, "", true)) {
                    self::requestDrainAndArm($configStore);
                    return;
                }
            } elseif (self::changeScanMarker($current, $marker) === 1) {
                self::requestDrainAndArm($configStore);
                return;
            }
        }
        if (self::recordScanEventAtCurrentCursor($prefix, $token)) {
            self::requestDrainAndArm($configStore);
            return;
        }
        (new Diagnostics_Factory())->makeStore()->recordError(
            "attribute_scan_request_failed", "indexing: product attribute recovery scan could not be recorded", \gmdate("c")
        );
    }

    private static function recordScanEventAtCurrentCursor(string $prefix, string $token): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->options)
            || !\method_exists($wpdb, "query") || !\method_exists($wpdb, "prepare")) {
            return false;
        }
                                                                           
                                                                           
        $sql = $wpdb->prepare(
            "UPDATE %i SET option_value = CONCAT(
                CASE WHEN SUBSTRING_INDEX(option_value, '|', 1) REGEXP %s
                    THEN CONCAT(%s, SUBSTRING_INDEX(SUBSTRING_INDEX(SUBSTRING_INDEX(option_value, '|', 1), ':', 5), ':', -1), ':dirty',
                        CASE WHEN SUBSTRING_INDEX(option_value, '|', 1) REGEXP ':faults$' THEN ':faults' ELSE '' END)
                    ELSE %s END,
                CASE WHEN option_value REGEXP '[|][0-9]+,[0-9]+$'
                    THEN CONCAT('|', SUBSTRING_INDEX(option_value, '|', -1)) ELSE '' END)
             WHERE option_name = %s",
            $wpdb->options,
            '^' . $prefix . '[0-9a-f]{16}:[0-9]+(:dirty)?(:faults)?([|]|$)',
            $prefix . $token . ':',
            $prefix . $token . ':0',
            self::OPTION_DRAIN_MIGRATION
        );
        if (!\is_string($sql) || $wpdb->query($sql) !== 1) {
            return false;
        }
        \wp_cache_delete(self::OPTION_DRAIN_MIGRATION, "options");
        \wp_cache_delete("alloptions", "options");
        return true;
    }

    private static function scanMarker(string $state): string {
        return \explode("|", $state, 2)[0];
    }

    private static function scanCursorSuffix(string $state): string {
        return \preg_match('/\|[0-9]+,[0-9]+\z/', $state, $parts) === 1 ? $parts[0] : "";
    }

                                                      
    private static function scanCursors(string $state): array {
        if (\preg_match('/\|([0-9]+),([0-9]+)\z/', $state, $parts) === 1) {
            return ["published" => (int) $parts[1], "deleted" => (int) $parts[2]];
        }
        return ["published" => 0, "deleted" => 0];
    }

    private static function changeScanMarker(string $observed, string $next): int|false {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->options) || !\method_exists($wpdb, "update")) {
            return false;
        }
        $changed = $wpdb->update($wpdb->options, ["option_value" => $next], [
            "option_name" => self::OPTION_DRAIN_MIGRATION, "option_value" => $observed,
        ]);
        \wp_cache_delete(self::OPTION_DRAIN_MIGRATION, "options");
        \wp_cache_delete("alloptions", "options");
        return $changed;
    }

    private function saveAttributeCursor(string $state, bool $delete, int $cursor): void {
        $cursors = self::scanCursors($state);
        $cursors[$delete ? "deleted" : "published"] = $cursor;
        $next = self::scanMarker($state) . "|" . $cursors["published"] . "," . $cursors["deleted"];
        if ($next !== $state && self::changeScanMarker($state, $next) === false) {
            $this->recordError("attribute_cursor_write_failed", "indexing: product attribute selector progress could not be recorded");
        }
    }

    private static function attributeScanPending(): bool {
        $cached = \get_option(self::OPTION_DRAIN_MIGRATION);
        if (!\class_exists("WooCommerce") && (!\is_string($cached) || !\str_starts_with($cached, self::ATTRIBUTE_SCAN_VERSION . ":"))) {
            return false;
        }
        $state = self::readAttributeScanState();
        return $state === null || $state === "0"
            || (\function_exists("wc_get_product") && !\str_contains($state, ":done"));
    }

       
                                                                                 
                                                                         
             
      
                                                                       
                                                                            
                                                                             
                                                                  
                                                                              
                                                                               
      
                                                                         
                                                                              
                                                                              
      
                                                                              
                                                                           
                                                                             
                                   
       
    public function armIfWorkRequested(): void {
        self::arm($this->configStore);
    }

       
                                                                  
       
    public static function armAfterDrainRequest(Config_StoreInterface $configStore): void {
        self::arm($configStore);
    }

       
                                                                    
      
                                                                        
                                                                               
                                                                                
                                                                              
                                                                            
                  
      
                                                                           
                                                          
                                                                            
                                             
      
                                                                          
                                                                          
                                                                               
                                                                             
                                                                         
                 
      
                                                                        
                                                                            
                                                                             
                                                                            
                                                                               
                                                                              
                                                                               
                                     
                                                                             
      
                                                                            
                                                                             
                                                             
       
    private static function arm(Config_StoreInterface $configStore): void {
                                                                             
                                                  
          
                                                                       
                                                                              
                                                                               
                                                                                 
          
                                                                             
                                                                             
                                                                           
                                                                         
                                                                              
                                       
        if (!self::configurationIsUsable($configStore)) {
                                                                         
                                                                         
                                                                       
                                 
            $next = \wp_next_scheduled(self::CRON_HOOK);
            if ($next !== false) {
                \wp_unschedule_event($next, self::CRON_HOOK);
            }
            return;
        }
        if (!self::drainIsOwed()) {
            return;
        }
                                                                  
                                                                          
                                                                               
                                                                               
                                                                           
                                                                              
                                                                           
                                                                             
                                         
        if (!\wp_next_scheduled(self::CRON_HOOK)) {
            \wp_schedule_event(\time(), "sole_engine_every_minute", self::CRON_HOOK);
        }
    }

       
                                                                            
                                                                          
                                                                           
                                                                          
                                          
      
                                                                                
                                                                                  
                                                                                
                                                                         
                                                           
      
                                                                           
                                                                       
                                                                               
                                               
      
                                                                          
                                                                            
                                                                     
                                                                              
                                                                               
                                                                      
      
                                                                                
                                                                               
                                                                              
                            
       
    public function reindexAll(): ?int {
        $this->lastReindexCleared = false;
                                                                              
                                                                              
                                                                               
                                                                           
                                                                        
                                                                   
                                                                             
                
        if (!self::configurationIsUsable($this->configStore)) {
            return null;
        }
        $this->initialObservation?->invalidate();
                                                                                
                                                                        
                                                                        
                                                                                 
                                                                            
                                                                       
                    
                                                                                 
                                                                            
                                                                              
                                                                            
                                                                 
        if (!$this->ledger->clearEverything()) {
            $this->recordError(
                "reindex_clear_failed",
                "reindexAll: the failure ledger clear failed; no reindex was queued"
            );
            return null;
        }
        if (!$this->processor->removeAllHashes()) {
            $this->recordError(
                "reindex_clear_failed",
                "reindexAll: the corpus receipt clear failed; no reindex was queued"
            );
            return null;
        }
        if (!$this->processor->resetAttributeReceipts()) {
            self::requestDrain();
            self::armAfterDrainRequest($this->configStore);
            $this->recordError("reindex_clear_failed", "reindexAll: attribute receipts could not be cleared");
            return null;
        }
        $this->lastReindexCleared = true;
        $this->resetWithdrawals();
        $this->maybeSchedule();
                                                                              
                                                                               
                                                                           
                                                                           
                                           
        return $this->countPendingPosts();
    }

    public function didLastReindexClear(): bool {
        return $this->lastReindexCleared;
    }

                                                                           
                                                                              
                                                                                 
                                                                                                    
                                            
    private function resetWithdrawals(): void {
        if (!$this->processor->removeAllWithdrawals()) {
            $this->recordError(
                "withdrawal_reset_failed",
                "reindexAll: deletion confirmations could not be cleared or counted; some protected posts may not be asked to be deleted again"
            );
        }
    }

       
                                                                              
                                                              
      
                                                 
       
    public function requeueAfterPurge(): bool {
        $this->initialObservation?->invalidate();
                                                                      
                                                                    
          
                                                                             
                                                                               
                                                           
        if (!$this->ledger->clearEverything()) {
            $this->recordError(
                "ledger_clear_failed",
                "requeueAfterPurge: the failure ledger could not be cleared; some posts may wait before they are sent again"
            );
        }
        $cleared = $this->processor->removeAllHashes();
        $attributesCleared = $this->processor->removeAllMetaKey(Indexing_AttributeIndexerInterface::META_VERSION);
        self::requestDrain();
        self::armAfterDrainRequest($this->configStore);
        return $cleared && $attributesCleared;
    }

       
                                                                           
                                                                             
      
                                                                             
       
    public function retryStopped(): bool {
        if (!$this->ledger->releaseAll()) {
            $this->recordError(
                "ledger_release_failed",
                "retry: the holds could not be released; no post was queued to be sent again"
            );
            return false;
        }
        if ($this->attributeDeletesPossible() && !$this->attributeReceipt->releaseStops()) {
            $this->recordError("attribute_release_failed", "retry: some product attribute holds could not be released");
            self::requestDrainAndArm($this->configStore);
            return false;
        }
        self::requestDrainAndArm($this->configStore);
        return true;
    }

       
                                                                        
                                                                                   
                                                                              
                                                 
       
    public function isBulkScheduled(): bool {
        return \wp_next_scheduled(self::CRON_HOOK) !== false;
    }

       
                                                                     
      
                                                                             
                            
       
    public function processBatch(): int {
        return $this->runReportedBatch()->processed();
    }

    public function runReportedBatch(): Indexing_BatchReportInterface {
        $report = $this->runBatchWork();
        $error = $report->lastErrorCode();
        $this->initialObservation?->observe(
            $this->ledger,
            $report->isPausedByPurge() || ($error !== null && $this->ledger->isSiteClassError($error) && $error !== "rate_limited")
        );
        return $report;
    }

    private function runBatchWork(): Indexing_BatchReportInterface {
                                                                          
                                                                             
                                                                            
                                                                            
                                                                         
                                                                                  
                                                              
          
                                                                               
                                                                            
                                                                               
                                                                             
                     
        if (!self::configurationIsUsable($this->configStore)) {
            $this->unschedule();
            return new Indexing_BatchReport(0, 0, false, null);
        }
                                                                             
                                                            
        $withdrawals = $this->processWithdrawals();
        $deleted = $withdrawals["deleted"];
        if ($withdrawals["purging"]) {
            $this->recordBatchRun($deleted > 0);
            return new Indexing_BatchReport($deleted, $withdrawals["failed"], true, $withdrawals["last_error"]);
        }
                                                                            
                                                                             
                                                
        $this->recoverInterruptedAttempts();
        foreach ([true, false] as $deleteAttributes) {
            $attributeWork = $deleteAttributes ? $this->processAttributeDeletes() : $this->processPublishedAttributes();
            $deleted += $attributeWork["deleted"];
            $withdrawals["failed"] += $attributeWork["failed"];
            if ($attributeWork["last_error"] !== null) {
                $withdrawals["last_error"] = $attributeWork["last_error"];
            }
            if ($attributeWork["purging"] || ($attributeWork["last_error"] !== null
                && $this->ledger->isSiteClassError($attributeWork["last_error"]))) {
                $this->recordBatchRun($deleted > 0);
                return new Indexing_BatchReport($deleted, $withdrawals["failed"], $attributeWork["purging"], $attributeWork["last_error"]);
            }
        }
        $scanError = null;
        $scanProgress = $this->processAttributeScan($scanError);
        if ($scanError !== null) {
            $purging = $scanError === "site_purging";
            if ($purging) {
                self::recordPurgeLockoutOnce($this->diagnostics);
            }
            $this->recordBatchRun($scanProgress || $deleted > 0);
            return new Indexing_BatchReport($deleted, $withdrawals["failed"], $purging, $scanError);
        }
        $posts = $this->selectForTick();
        if (\count($posts) === 0) {
                                                                              
                                                                              
                                                                  
            if ($this->countPendingPosts() === 0 && $this->countOwedWithdrawals() === 0 && !self::attributeScanPending()) {
                $this->unschedule();
                self::clearDrainOwed();
            }
            $this->recordBatchRun($scanProgress || $deleted > 0);
            return new Indexing_BatchReport($deleted, $withdrawals["failed"], false, $withdrawals["last_error"]);
        }
        $token = \bin2hex(\random_bytes(4));
        $processed = 0;
        $failed = 0;
                                                                          
        $skipped = 0;
        $consecutiveFailures = 0;
        $purging = false;
                                                                             
        $lastError = $withdrawals["last_error"];
        foreach ($posts as $selected) {
                                                                               
                                                                              
                                                               
            $post = $this->processor->readFreshPost($selected->ID);
            if ($post === null || !$this->processor->isIndexable($post)) {
                if ($post !== null && $this->processor->isProtected($post)) {
                    self::requestDrainAndArm($this->configStore);
                }
                $skipped++;
                continue;
            }
            $ordinaryOwed = $this->processor->getStoredHash($post->ID) === null;
            $product = $post->post_type === "product";
            if ($post->post_type === "product"
                && !$this->ledger->moveLegacyAttributeHistory($post->ID, $this->client->currentSiteId(), $this->attributeReceipt)) {
                $this->recordError("attribute_history_migration_failed", "indexing: product " . $post->ID . " legacy attribute history could not be transferred");
                $skipped++;
                continue;
            }
            $hash = $this->processor->computeContentHash($post);
            $mark = \substr($hash, 0, 16);
            $contentHeld = $product && $this->ledger->mustWaitForField($post->ID, $mark, false);
            if ($contentHeld || !$ordinaryOwed) {
                $skipped++;
                continue;
            }
                                                                         
                                                                            
            $this->ledger->beginAttempt($post->ID, $token);
            $chunks = $this->processor->buildChunkPayload($post, $hash);
            if (\count($chunks) === 0) {
                $attributeOwed = $this->productAttributesOwed($post);
                $this->processor->storeHash($post->ID, $hash, $attributeOwed);
                if ($attributeOwed) {
                    $this->ledger->clearFieldFailure($post->ID, false);
                }
                $this->ledger->endAttempt($post->ID, $token);
                $processed++;
                                                                            
                                                                                
                                                              
                $consecutiveFailures = 0;
                continue;
            }
            $this->processor->removeWithdrawal($post->ID);
            $initialLease = $product ? $this->initialObservation?->begin($post->ID) : null;
            $result = $initialLease !== null && $this->client instanceof Indexing_ObservedEmbeddingsInterface
                ? $this->client->indexObservedChunks($chunks, $initialLease)
                : $this->client->indexChunks($chunks);
            $receiptConfirmed = false;
                                                                               
                                                                             
            if ($result["error"] === null) {
                $attributeOwed = $this->productAttributesOwed($post);
                $this->processor->storeHash($post->ID, $hash, $attributeOwed);
                $receiptConfirmed = $this->initialObservation?->confirmReceipt($initialLease, $post->ID, $hash) === true;
                if ($attributeOwed) {
                    $this->ledger->clearFieldFailure($post->ID, false);
                }
                                                                                 
                $this->ledger->recordAccepted();
            }
            if ($this->processor->discardSendIfProtected($post->ID)) {
                self::requestDrainAndArm($this->configStore);
            }
            if ($result["error"] === "site_purging") {
                                                                             
                                                                           
                                                                                
                                                                              
                                                                     
                                                                               
                                                               
                  
                                                                     
                                                                             
                                                
                self::recordPurgeLockoutOnce($this->diagnostics);
                $this->ledger->endAttempt($post->ID, $token);
                $this->initialObservation?->settle($initialLease, $result);

                                                                                
                                                                              
                                                                               
                                                                            
                                                                                
                                                                               
                $purging = true;
                break;
            }
            if ($result["error"] !== null) {
                $this->recordError($result["error"], "indexing: bulk post " . $post->ID . " (" . $post->post_type . ") failed: " . $result["error"]);
                $failed++;
                $lastError = $result["error"];
                                                                                  
                                                                                  
                                                 
                if ($this->ledger->isSiteClassError($result["error"])) {
                    $this->ledger->endAttempt($post->ID, $token);
                    $this->initialObservation?->settle($initialLease, $result);
                    break;
                }
                $this->noteFailure($post, $hash, $result["error"]);
                $this->ledger->endAttempt($post->ID, $token);
                $this->initialObservation?->settle($initialLease, $result);
                $consecutiveFailures++;
                                                                                 
                                                                              
                                                                               
                                                                                  
                if ($consecutiveFailures >= self::BATCH_CONSECUTIVE_FAILURE_LIMIT) {
                    break;
                }
                continue;
            }
            $this->ledger->endAttempt($post->ID, $token);
            $this->initialObservation?->settle($initialLease, $result, $receiptConfirmed);
            $consecutiveFailures = 0;
            $this->recordSuccess();
            $processed++;
        }
                                                                                  
                                                                                
                                                    
        $this->recordBatchRun($scanProgress || $processed > 0 || $deleted > 0);
                                                                              
                                                                              
                                                                                
                             
                                                                               
                                                                              
                                                         
          
                                                                                
                                                                                
                                                                             
                                                                               
                                                                      
                                                       
        if (!$purging && ($processed + $failed + $skipped) >= \count($posts)) {
                                                                                  
                                                                            
                                                                       
                                                                               
                                                                              
            if ($this->countPendingPosts() === 0 && $this->countOwedWithdrawals() === 0 && !self::attributeScanPending()) {
                $this->unschedule();
                self::clearDrainOwed();
            }
        }
                                                                            
                                               
        return new Indexing_BatchReport($processed + $deleted, $withdrawals["failed"] + $failed, $purging, $lastError);
    }

       
                                                                        
                                                                               
                                                                              
                                                                            
                         
      
                         
       
    private function selectForTick(): array {
        $exclude = $this->ledger->liveAttemptPostIds();
        $retries = $this->getUnindexedPosts(self::BATCH_SIZE, self::PASS_RETRY, $exclude);
        $fresh = $this->getUnindexedPosts(self::BATCH_SIZE, self::PASS_FRESH, $exclude);
        $reserved = \min(self::RETRY_SLOTS, \count($retries));
        $freshTaken = \min(\count($fresh), self::BATCH_SIZE - $reserved);
        $retriesTaken = \min(\count($retries), self::BATCH_SIZE - $freshTaken);
        $fresh = \array_slice($fresh, 0, $freshTaken);
        $retries = \array_slice($retries, 0, $retriesTaken);
        $posts = [];
        $longest = \max(\count($fresh), \count($retries));
        for ($i = 0; $i < $longest; $i++) {
            if (isset($fresh[$i])) {
                $posts[] = $fresh[$i];
            }
            if (isset($retries[$i])) {
                $posts[] = $retries[$i];
            }
        }
        return $posts;
    }

       
                                                                             
                                                                            
                                       
       
    private function recoverInterruptedAttempts(): void {
        foreach ($this->ledger->staleAttempts() as $note) {
            if ($note["future"]) {
                $this->recordError("attempt_note_future", "indexing: an attempt note for post " . $note["post"] . " is dated in the future and was cleared");
                $this->ledger->endAttempt($note["post"], $note["token"]);
                continue;
            }
            $post = $this->processor->readFreshPost($note["post"]);
            if ($post !== null && $this->processor->isIndexable($post) && $this->processor->getStoredHash($post->ID) === null) {
                $rows = $post->post_type === "product" ? $this->attributeReceipt->rows($post->ID) : null;
                $attributeSince = $rows === null ? null : $this->attributePendingSince($rows);
                                                                                         
                                                                                         
                if ($attributeSince === null || $attributeSince < $note["since"]) {
                    if ($post->post_type === "product" && !$this->ledger->moveLegacyAttributeHistory(
                        $post->ID, $this->client->currentSiteId(), $this->attributeReceipt
                    )) {
                        $this->recordError("attribute_history_migration_failed", "indexing: product " . $post->ID . " legacy attribute history could not be transferred");
                        continue;
                    }
                    $mark = \substr($this->processor->computeContentHash($post), 0, 16);
                    $this->recordError("attempt_interrupted", "indexing: bulk post " . $post->ID . " did not finish an attempt");
                    $outcome = $this->ledger->recordInterrupted($post->ID, $mark, $note["since"]);
                    $line = $this->ledger->outcomeLine($post->ID, $outcome, "attempt_interrupted");
                    if ($line !== null) {
                        $this->recordError("attempt_interrupted", $line);
                    }
                }
            }
            $this->ledger->endAttempt($note["post"], $note["token"]);
        }
    }

                                                                                    
    private function noteFailure(\WP_Post $post, string $hash, string $code): void {
        $line = $this->ledger->outcomeLine($post->ID, $this->ledger->recordFailure($post->ID, \substr($hash, 0, 16)), $code);
        if ($line !== null) {
            $this->recordError($code, $line);
        }
    }

       
                                                                                 
                                                                            
                                                                               
                                                                              
                                                         
                                                        
       
    public function anyReceiptSurvives(): bool {
        return !$this->processor->removeAllHashesWasEffective()
            || $this->processor->attributeReceiptsMayNeedReset();
    }

                                                                               
    public function countPendingPosts(): ?int {
        $posts = $this->countLedgerKind(self::COUNT_PENDING);
        $deletes = $this->countAttributeDeletes(self::COUNT_PENDING);
        return $posts === null || $deletes === null ? null : $posts + $deletes;
    }

                                                                            
    public function countDuePosts(): ?int {
        $posts = $this->countLedgerKind(self::COUNT_DUE);
        $deletes = $this->countAttributeDeletes(self::COUNT_DUE);
        return $posts === null || $deletes === null ? null : $posts + $deletes;
    }

    private function attributeDeleteSql(string $columns, string $tail = "", string $kind = self::COUNT_PENDING): ?string {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->posts, $wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $site = $this->client->currentSiteId();
        if ($site === "") {
            return null;
        }
        $unprotected = Indexing_ContentProcessor::unprotectedSql("p");
        $waiting = $kind === self::COUNT_DUE || $kind === self::COUNT_WAITING ? $this->attributeHoldSql("p", false, true) : null;
        if (($kind === self::COUNT_DUE || $kind === self::COUNT_WAITING) && $waiting === null) {
            return null;
        }
        $eligible = match ($kind) {
            self::COUNT_PENDING => "1 = 1",
            self::COUNT_DUE => "NOT ({$waiting})",
            self::COUNT_WAITING => $waiting,
            self::COUNT_STOPPED => "1 = 0",
            default => throw new \LogicException("Unknown attribute-delete count kind"),
        };
        $sql = $wpdb->prepare(
            "SELECT {$columns} FROM {$wpdb->posts} p WHERE p.post_type = 'product'
             AND p.post_status <> 'publish' AND p.post_status <> 'auto-draft' AND {$unprotected}
             AND {$eligible} AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} ad
                 WHERE ad.post_id = p.ID AND ad.meta_key = %s)
             AND NOT ((SELECT COUNT(*) FROM {$wpdb->postmeta} ac WHERE ac.post_id = p.ID AND ac.meta_key = %s) = 1
                 AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} ac WHERE ac.post_id = p.ID AND ac.meta_key = %s
                     AND ac.meta_value REGEXP %s AND RIGHT(ac.meta_value, 1) = '}'
                     AND BINARY ac.meta_value = BINARY LOWER(ac.meta_value))) {$tail}",
            Indexing_AttributeIndexerInterface::META_VERSION,
            Indexing_AttributeIndexerInterface::META_VERSION,
            Indexing_AttributeIndexerInterface::META_VERSION,
            Indexing_AttributeStateCodec::deletionPattern($this->attributeReceipt->deletionValue($site))
        );
        return \is_string($sql) ? $sql : null;
    }

    private function countAttributeDeletes(string $kind): ?int {
        global $wpdb;
        if (!$this->attributeDeletesPossible()) {
            return 0;
        }
        $sql = $this->attributeDeleteSql("COUNT(*)", "", $kind);
        if ($sql === null) {
            return null;
        }
        $count = $wpdb->get_var($sql);
        return $count === null ? null : (int) $count;
    }

                                                                                       
    private function processAttributeDeletes(): array {
        global $wpdb;
        if (!$this->attributeDeletesPossible() || !Indexing_Wpdb::isAskable($wpdb) || !\method_exists($wpdb, "get_col")) {
            return $this->emptyAttributeReport();
        }
        $state = self::readAttributeScanState();
        if ($state === null) {
            return $this->emptyAttributeReport();
        }
        $after = self::scanCursors($state)["deleted"];
        $sql = $this->attributeDeleteSql("p.ID", "AND p.ID > " . $after . " ORDER BY p.ID LIMIT " . self::ATTRIBUTE_SCAN_BATCH, self::COUNT_DUE);
        if ($sql === null) {
            return $this->emptyAttributeReport();
        }
        $ids = $wpdb->get_col($sql);
        if (!\is_array($ids) || !empty($wpdb->last_error)) {
            $this->recordError("attribute_delete_page_failed", "indexing: product attribute deletion page could not be read");
            return $this->emptyAttributeReport();
        }
        return $this->processAttributePage(\array_map("intval", $ids), $state, $after, true);
    }

                                                                                       
    private function processPublishedAttributes(): array {
        global $wpdb;
        if (!\function_exists("wc_get_product") || !\in_array("product", $this->processor->publicPostTypes(), true)
            || !Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->posts)) {
            return $this->emptyAttributeReport();
        }
        $state = self::readAttributeScanState();
        $owed = $this->attributeOwedSql($wpdb->posts);
        if ($state === null || $owed === null) {
            return $this->emptyAttributeReport();
        }
        $after = self::scanCursors($state)["published"];
        $narrow = static function (mixed $where, mixed $query = null) use ($after, $owed): mixed {
            global $wpdb;
            if (!\is_string($where) || !($query instanceof \WP_Query) || $query->get("sole_engine_attribute_page") !== true) {
                return $where;
            }
            return $where . " AND " . Indexing_ContentProcessor::unprotectedSql($wpdb->posts)
                . " AND {$wpdb->posts}.ID > " . $after . " AND " . $owed;
        };
        \add_filter("posts_where", $narrow, 10, 2);
        try {
            $query = new \WP_Query([
                "sole_engine_attribute_page" => true,
                "post_type" => "product", "post_status" => "publish",
                "posts_per_page" => self::ATTRIBUTE_SCAN_BATCH,
                "fields" => "ids", "orderby" => "ID", "order" => "ASC", "no_found_rows" => true,
                "ignore_sticky_posts" => true, "update_post_meta_cache" => false, "update_post_term_cache" => false,
                "cache_results" => false,
            ]);
        } finally {
            \remove_filter("posts_where", $narrow, 10);
        }
        if (!empty($wpdb->last_error)) {
            $this->recordError("attribute_index_page_failed", "indexing: published product attribute page could not be read");
            return $this->emptyAttributeReport();
        }
        $ids = \array_map(static fn(mixed $row): int => $row instanceof \WP_Post ? $row->ID : (int) $row, $query->posts);
        return $this->processAttributePage($ids, $state, $after, false);
    }

                                                                                                         
    private function processAttributePage(array $ids, string $state, int $after, bool $delete): array {
        $report = $this->emptyAttributeReport();
        $budget = new Indexing_AttributeBudget(self::ATTRIBUTE_DIRECT_SLOTS);
        $cursor = $ids === [] ? 0 : $after;
        foreach ($ids as $postId) {
            if (!$budget->hasRoom()) {
                break;
            }
            if ($postId <= $cursor) {
                $this->recordError("attribute_page_order_failed", "indexing: product attribute page was out of order");
                return $report;
            }
            $cursor = $postId;
            $post = $this->processor->readFreshPost($postId);
            if ($post === null || $post->post_type !== "product" || ($post->post_status === "publish") === $delete) {
                continue;
            }
            if (!$this->ledger->moveLegacyAttributeHistory($postId, $this->client->currentSiteId(), $this->attributeReceipt)) {
                $this->recordError("attribute_history_migration_failed", "indexing: product " . $postId . " legacy attribute history could not be transferred");
                continue;
            }
            $error = $this->attributeIndexer->process($post, false, $budget);
            if ($error === null) {
                if ($this->attributeIndexer->wasIndexAccepted()) {
                    $this->recordSuccess();
                }
                $report["deleted"]++;
                continue;
            }
            if ($error === Indexing_AttributeIndexerInterface::RETRY_WAITING) {
                continue;
            }
            $report["failed"]++;
            $report["last_error"] = $error;
            $this->recordError($error, "indexing: product " . $postId . " attribute operation failed: " . $error);
            if ($error === "site_purging") {
                self::recordPurgeLockoutOnce($this->diagnostics);
                $report["purging"] = true;
                break;
            }
            if ($this->ledger->isSiteClassError($error)) {
                break;
            }
        }
        $this->saveAttributeCursor($state, $delete, $cursor);
        return $report;
    }

                                                                                       
    private function emptyAttributeReport(): array {
        return ["deleted" => 0, "failed" => 0, "last_error" => null, "purging" => false];
    }

    private function attributeDeletesPossible(): bool {
        $marker = \get_option(self::OPTION_DRAIN_MIGRATION);
        return \class_exists("WooCommerce") || (\is_string($marker) && (self::scanMarker($marker) === "0"
            || \str_starts_with($marker, self::ATTRIBUTE_SCAN_VERSION . ":")));
    }

                                                                    
                                                                         
                                                                 
    private function processAttributeScan(?string &$terminalError = null): bool {
        global $wpdb;
        if (!\function_exists("wc_get_product") || !\function_exists("wc_get_text_attributes")) {
            return false;
        }
        if (!self::attributeScanPending()) {
            return false;
        }
        $state = self::readAttributeScanState();
        if ($state !== null && self::scanMarker($state) === self::ATTRIBUTE_SCAN_VERSION . ":inactive") {
            self::requestAttributeScan($this->configStore, $this->client->currentSiteId());
            return false;
        }
        if ($state === null || \preg_match('/\\A3:([0-9a-f]{64}):scan:([0-9a-f]{16}):([0-9]+)(:dirty)?(:faults)?\\z/', self::scanMarker($state), $parts) !== 1) {
            $this->recordError("attribute_scan_unreadable", "indexing: product attribute recovery scan could not be read");
            return false;
        }
        $site = $this->client->currentSiteId();
        if ($site === "" || \hash("sha256", $site) !== $parts[1]) {
            self::requestAttributeScan($this->configStore, $site);
            return false;
        }
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->posts, $wpdb->postmeta, $wpdb->options)
            || !\method_exists($wpdb, "get_col") || !\method_exists($wpdb, "update")) {
            return false;
        }
        $sql = $wpdb->prepare(
            "SELECT ID FROM %i WHERE ID > %d ORDER BY ID LIMIT %d",
            $wpdb->posts,
            (int) $parts[3],
            self::ATTRIBUTE_SCAN_BATCH
        );
        if (!\is_string($sql)) {
            return false;
        }
        $ids = $wpdb->get_col($sql);
        if (!\is_array($ids) || !empty($wpdb->last_error)) {
            $this->recordError("attribute_scan_read_failed", "indexing: product attribute recovery page could not be read");
            return false;
        }
        $last = (int) $parts[3];
        $unreadable = [];
        $budget = new Indexing_AttributeBudget(1);
        foreach ($ids as $rawId) {
            $postId = (int) $rawId;
            if ($postId <= $last) {
                $this->recordError("attribute_scan_read_failed", "indexing: product attribute recovery page was out of order");
                return false;
            }
            $post = $this->processor->readFreshPost($postId);
            if ($post === null) {
                $last = $postId;
                $unreadable[] = $postId;
                continue;
            }
            if ($post->post_type !== "product" || $post->post_status === "auto-draft" || $this->processor->isProtected($post)) {
                $last = $postId;
                continue;
            }
            $rows = $this->attributeReceipt->rows($postId);
            if ($rows === [] && $post->post_status !== "publish" && !$budget->hasRoom()) {
                break;
            }
            $last = $postId;
            if ($rows === null) {
                $unreadable[] = $postId;
                continue;
            }
            if ($rows === [] && $post->post_status !== "publish") {
                if (!$this->attributeReceipt->ensureOwed($postId)) {
                    $unreadable[] = $postId;
                    continue;
                }
                if ($budget->hasRoom()) {
                    $error = $this->attributeIndexer->process($post, false, $budget);
                    if ($error !== null && $error !== Indexing_AttributeIndexerInterface::RETRY_WAITING) {
                        $this->recordError($error, "indexing: product " . $postId . " discovered attribute deletion failed: " . $error);
                        if ($this->ledger->isSiteClassError($error)) {
                            $terminalError = $error;
                            break;
                        }
                    }
                }
                continue;
            }
            if ($rows === [] || !$this->processor->isIndexable($post)) {
                continue;
            }
            $text = $this->attributeSource->snapshot($postId);
            if ($text === null) {
                $unreadable[] = $postId;
                continue;
            }
            $version = $this->attributeSource->version($text);
            foreach ($rows as $row) {
                if (!$this->attributeReceipt->reconcileSource($postId, $row, $site, $version)) {
                    $unreadable[] = $postId;
                    break;
                }
            }
        }
        if ($unreadable !== []) {
            $this->recordError("attribute_source_unavailable", "indexing: " . \count($unreadable)
                . " product attribute sources could not be read; examples: " . \implode(", ", \array_slice($unreadable, 0, 5)));
        }
        $prefix = self::ATTRIBUTE_SCAN_VERSION . ":" . $parts[1] . ":";
        $dirty = ($parts[4] ?? "") === ":dirty";
        $faults = $unreadable !== [] || ($parts[5] ?? "") === ":faults";
        $completed = \time() - ($faults ? self::ATTRIBUTE_CLEAN_SCAN_INTERVAL - self::ATTRIBUTE_POLL_INTERVAL : 0);
        $next = $ids === []
            ? ($dirty ? $prefix . "scan:" . $parts[2] . ":0" : $prefix . "done:" . $completed)
            : $prefix . "scan:" . $parts[2] . ":" . $last . ($dirty ? ":dirty" : "") . ($faults ? ":faults" : "");
                                                                           
        $updated = self::changeScanMarker($state, $next . self::scanCursorSuffix($state));
        self::requestDrainAndArm($this->configStore);
        if ($updated === false) {
            $this->recordError("attribute_scan_write_failed", "indexing: product attribute recovery progress could not be recorded");
            return false;
        }
        return $ids !== [];
    }

                                                                       
    public function countWaitingPosts(): ?int {
        $posts = $this->countLedgerKind(self::COUNT_WAITING);
        $deletes = $this->countAttributeDeletes(self::COUNT_WAITING);
        return $posts === null || $deletes === null ? null : $posts + $deletes;
    }

                                                                     
    public function countStoppedPosts(): ?int {
        $posts = $this->countLedgerKind(self::COUNT_STOPPED);
        $deletes = $this->countAttributeDeletes(self::COUNT_STOPPED);
        return $posts === null || $deletes === null ? null : $posts + $deletes;
    }

       
                                                                              
                                                                              
                                      
      
                         
       
    public function listStoppedPosts(int $limit): array {
        $publicTypes = $this->processor->publicPostTypes();
        if ($limit < 1) {
            return [];
        }
        if (\count($publicTypes) === 0) {
            return [];
        }
        $attributeStop = \function_exists("wc_get_product") && \in_array("product", $publicTypes, true);
        $onlyUnprotected = function (mixed $where, mixed $query = null) use ($attributeStop): mixed {
            global $wpdb;
            if (!\is_string($where) || !($query instanceof \WP_Query) || $query->get(self::QUERY_VAR_UNPROTECTED) !== true) {
                return $where;
            }
            $where .= " AND " . Indexing_ContentProcessor::unprotectedSql($wpdb->posts);
            if ($attributeStop) {
                $content = $this->ledger->sqlStopped($wpdb->posts);
                $attribute = $this->attributeHoldSql($wpdb->posts, true);
                $where .= $attribute === null
                    ? " AND " . $content
                    : " AND ({$content} OR ({$wpdb->posts}.post_type = 'product' AND {$attribute}))";
            }
            return $where;
        };
        \add_filter("posts_where", $onlyUnprotected, 10, 2);
        try {
            $query = new \WP_Query([
                self::QUERY_VAR_UNPROTECTED => true,
                "post_type" => $publicTypes,
                "post_status" => "publish",
                "posts_per_page" => $limit,
                "ignore_sticky_posts" => true,
                "meta_query" => $attributeStop ? [] : [
                    [
                        "key" => Indexing_ContentProcessor::META_HOLD,
                        "value" => (string) Indexing_FailureLedger::STOPPED,
                    ],
                ],
                "orderby" => "ID",
                "order" => "ASC",
                "no_found_rows" => true,
                "update_post_meta_cache" => false,
                "update_post_term_cache" => false,
            ]);
        } finally {
            \remove_filter("posts_where", $onlyUnprotected, 10);
        }
        return $query->posts;
    }

       
                                                                            
                                                              
      
                                                                             
                                                                             
                                                                        
                                                                                
                                                                          
                                     
      
                                                                          
                                                                              
                                                                            
                                                                         
                                                                            
            
       
    private function countLedgerKind(string $kind): ?int {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return null;
        }
        $publicTypes = $this->processor->publicPostTypes();
        if (\count($publicTypes) === 0) {
            return 0;
        }
        $placeholders = \implode(",", \array_fill(0, \count($publicTypes), "%s"));
        $unprotected = Indexing_ContentProcessor::unprotectedSql("p");
        $args = $publicTypes;
        $join = "";
        $where = "";
        $attribute = null;
        $canIndexAttributes = \function_exists("wc_get_product") && \in_array("product", $publicTypes, true);
        if ($canIndexAttributes) {
            $owed = $this->attributeOwedSql("p");
            $stopped = $this->attributeHoldSql("p", true);
            $waiting = $kind === self::COUNT_WAITING || $kind === self::COUNT_DUE ? $this->attributeHoldSql("p", false) : null;
            if ($owed === null || $stopped === null || (($kind === self::COUNT_DUE || $kind === self::COUNT_WAITING) && $waiting === null)) {
                return null;
            }
            $predicate = match ($kind) {
                self::COUNT_STOPPED => $stopped,
                self::COUNT_WAITING => $waiting,
                self::COUNT_PENDING => "{$owed} AND NOT ({$stopped})",
                self::COUNT_DUE => "{$owed} AND NOT ({$stopped}) AND NOT ({$waiting})",
                default => throw new \LogicException("Unknown attribute count kind"),
            };
            $attribute = "(p.post_type = 'product' AND {$predicate})";
        }
        if ($kind === self::COUNT_PENDING || $kind === self::COUNT_DUE) {
            $join = "LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = %s";
            $content = $this->ledger->sqlNotStopped("p");
            if ($kind === self::COUNT_DUE) {
                $content .= " AND " . $this->ledger->sqlNotWaiting("p");
            }
            $legacyAttributeOnly = $canIndexAttributes ? $this->attributeOnlyFailureSql("p") : null;
            if ($legacyAttributeOnly !== null) {
                $content = "({$content} OR (p.post_type = 'product' AND {$legacyAttributeOnly}))";
            }
            $where = "pm.meta_value IS NULL AND {$content}";
            $args = \array_merge([Indexing_ContentProcessor::META_INDEXED_HASH], $publicTypes);
        } elseif ($kind === self::COUNT_WAITING) {
            $where = $this->ledger->sqlWaiting("p");
        } else {
            $where = $this->ledger->sqlStopped("p");
        }
        $where = $attribute === null ? "AND {$where}" : "AND (({$where}) OR {$attribute})";
                                                                                      
        $sql = $wpdb->prepare(
            "SELECT COUNT(DISTINCT p.ID) AS sole_engine_count_{$kind} FROM {$wpdb->posts} p
             {$join}
             WHERE p.post_status = 'publish'
             AND {$unprotected}
             AND p.post_type IN ($placeholders)
             {$where}",
            $args
        );
        if (!\is_string($sql)) {
            return null;
        }
        $count = $wpdb->get_var($sql);
        if ($count === null) {
            return null;
        }
        return (int) $count;
    }

       
                                                        
      
                                                                             
                               
       
    public function countOwedWithdrawals(): ?int {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return null;
        }
        $publicTypes = $this->processor->publicPostTypes();
        if (\count($publicTypes) === 0) {
            return 0;
        }
        $sql = $this->prepareOwedWithdrawalSql("COUNT(*)", $publicTypes, "", []);
        if ($sql === null) {
            return null;
        }
        $count = $wpdb->get_var($sql);
        if ($count === null) {
            return null;
        }
        return (int) $count;
    }

    public function isCronStale(): bool {
                                                                            
                                                                             
                                                                               
                                          
        if (!self::drainIsOwed()) {
            return false;
        }
                                                                            
                                                                          
                                             
                                                                                
                                                                     
        if ($this->countDuePosts() === 0 && $this->countOwedWithdrawals() === 0 && !self::attributeScanPending()) {
            return false;
        }
        $lastRun = \get_option(self::OPTION_LAST_BATCH_RUN);
        if (!\is_string($lastRun) || $lastRun === "") {
                                                                             
                                                                               
                                                                                 
                                                                            
                                                                           
                                             
              
                                                                               
                                                                               
                                                                              
                                    
            $owedSince = self::drainOwedSince();
            if ($owedSince === null) {
                return true;
            }
            return (\time() - $owedSince) > self::STALE_THRESHOLD_SECONDS;
        }
        return (\time() - (int) $lastRun) > self::STALE_THRESHOLD_SECONDS;
    }

    public function getLastBatchRun(): ?string {
        $value = \get_option(self::OPTION_LAST_BATCH_RUN);
        if (\is_string($value) && $value !== "") {
            return $value;
        }
        return null;
    }

    private function recordSuccess(): void {
        $this->diagnostics->recordSuccess(\gmdate("c"));
    }

    private function recordError(string $code, string $context): void {
        $this->diagnostics->recordError($code, $context, \gmdate("c"));
    }

       
                    
       
    private function getOwedWithdrawalIds(int $limit, int $offset): array {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return [];
        }
        $publicTypes = $this->processor->publicPostTypes();
        if (\count($publicTypes) === 0) {
            return [];
        }
        $sql = $this->prepareOwedWithdrawalSql(
            "p.ID",
            $publicTypes,
            " ORDER BY p.ID ASC LIMIT %d OFFSET %d",
            [$limit, $offset]
        );
        if ($sql === null) {
            return [];
        }
        return \array_map("intval", (array) $wpdb->get_col($sql));
    }

       
                                                                              
                                                                             
                                                                               
                                                                           
                                                                           
      
                                                                              
                                                                               
                                              
      
                               
                         
       
    private function getUnindexedPosts(int $limit, int $pass, array $excludeIds): array {
        global $wpdb;
        $publicTypes = $this->processor->publicPostTypes();
        if (\count($publicTypes) === 0) {
            return [];
        }
                                                                               
                                                                
        $onlyUnprotected = function (mixed $where, mixed $query = null): mixed {
            global $wpdb;
            if (!\is_string($where) || !($query instanceof \WP_Query) || $query->get(self::QUERY_VAR_UNPROTECTED) !== true) {
                return $where;
            }
            $where .= " AND " . Indexing_ContentProcessor::unprotectedSql($wpdb->posts);
            $where .= " AND " . ($query->get(self::QUERY_VAR_PASS) === self::PASS_FRESH
                ? $this->ledger->sqlNoRecord($wpdb->posts)
                : $this->ledger->sqlHasRecord($wpdb->posts));
            $notWaiting = $this->ledger->sqlNotWaiting($wpdb->posts);
            $legacyAttributeOnly = \in_array("product", $this->processor->publicPostTypes(), true)
                ? $this->attributeOnlyFailureSql($wpdb->posts) : null;
            $where .= " AND " . ($legacyAttributeOnly === null ? $notWaiting
                : "({$notWaiting} OR ({$wpdb->posts}.post_type = 'product' AND {$legacyAttributeOnly}))");
            $excluded = $query->get(self::QUERY_VAR_EXCLUDE);
            if (\is_array($excluded) && $excluded !== []) {
                $where .= " AND {$wpdb->posts}.ID NOT IN (" . \implode(",", \array_map("intval", $excluded)) . ")";
            }
            return $where;
        };
        \add_filter("posts_where", $onlyUnprotected, 10, 2);
        try {
            $args = [
                self::QUERY_VAR_UNPROTECTED => true,
                self::QUERY_VAR_PASS => $pass,
                self::QUERY_VAR_EXCLUDE => $excludeIds,
                "post_type" => $publicTypes,
                "post_status" => "publish",
                "posts_per_page" => $limit,
                                                                       
                                                                             
                                                                               
                                                                              
                                        
                "ignore_sticky_posts" => true,
                "orderby" => "ID",
                "order" => "ASC",
                "no_found_rows" => true,
                "update_post_meta_cache" => false,
                "update_post_term_cache" => false,
            ];
            $args["meta_query"] = [["key" => Indexing_ContentProcessor::META_INDEXED_HASH, "compare" => "NOT EXISTS"]];
            $query = new \WP_Query($args);
        } finally {
            \remove_filter("posts_where", $onlyUnprotected, 10);
        }
        return $query->posts;
    }

       
                                                                             
                                                                                
                                                  
      
                                   
                                       
       
    private function prepareOwedWithdrawalSql(string $columns, array $publicTypes, string $tail, array $tailArgs): ?string {
        global $wpdb;
        $placeholders = \implode(",", \array_fill(0, \count($publicTypes), "%s"));
        $protected = Indexing_ContentProcessor::protectedSql("p");
        $sql = $wpdb->prepare(
            "SELECT {$columns} FROM {$wpdb->posts} p
             WHERE {$protected}
             AND p.post_status <> 'auto-draft'
             AND p.post_type IN ($placeholders)
             AND (
                 NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} w
                     WHERE w.post_id = p.ID AND w.meta_key = %s AND w.meta_value = %s)
                 OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} i
                     WHERE i.post_id = p.ID AND i.meta_key = %s)
                 OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} a
                     WHERE a.post_id = p.ID AND a.meta_key = %s)
             ){$tail}",
            \array_merge(
                $publicTypes,
                [
                    Indexing_ContentProcessor::META_WITHDRAWN,
                    Indexing_ContentProcessor::confirmationFor($this->client->currentSiteId()),
                    Indexing_ContentProcessor::META_INDEXED_HASH,
                    Indexing_AttributeIndexerInterface::META_VERSION,
                ],
                $tailArgs
            )
        );
        return \is_string($sql) ? $sql : null;
    }

       
                                 
      
                                                                              
                                                                             
                                                                              
                                            
      
                                                                             
                               
      
                                                                                   
       
    private function processWithdrawals(): array {
        $offset = $this->readOffset(self::OPTION_WITHDRAWAL_OFFSET);
        $postIds = $this->getOwedWithdrawalIds(self::BATCH_SIZE, $offset);
        if ($postIds === [] && $offset > 0) {
            self::clearOffset(self::OPTION_WITHDRAWAL_OFFSET);
            $postIds = $this->getOwedWithdrawalIds(self::BATCH_SIZE, 0);
        }
        $deleted = 0;
        $failed = 0;
        $skipped = 0;
        $consecutiveFailures = 0;
        $purging = false;
        $lastError = null;
        foreach ($postIds as $postId) {
            $post = $this->processor->readFreshPost($postId);
            if ($post === null || !$this->processor->isWithdrawalOwed($post, $this->client->currentSiteId())) {
                $skipped++;
                continue;
            }
            $result = $this->processor->withdraw($postId, $this->client);
            if ($result["indexing_owed"]) {
                self::requestDrainAndArm($this->configStore);
            }
            if ($result["error"] === "site_purging") {
                self::recordPurgeLockoutOnce($this->diagnostics);
                $purging = true;
                break;
            }
            if ($result["error"] !== null) {
                $this->recordError($result["error"], "indexing: bulk post " . $postId . " protected-content delete failed: " . $result["error"]);
                $failed++;
                $consecutiveFailures++;
                $lastError = $result["error"];
                if ($consecutiveFailures >= self::BATCH_CONSECUTIVE_FAILURE_LIMIT) {
                    break;
                }
                continue;
            }
            $consecutiveFailures = 0;
            $this->recordSuccess();
            $deleted++;
        }
        if ($deleted > 0) {
            self::clearOffset(self::OPTION_WITHDRAWAL_OFFSET);
        } else {
            $this->advanceOffset(self::OPTION_WITHDRAWAL_OFFSET, $failed + $skipped);
        }
        return ["deleted" => $deleted, "failed" => $failed, "last_error" => $lastError, "purging" => $purging];
    }

    private function recordBatchRun(bool $progressed): void {
        if ($progressed) {
            \update_option(self::OPTION_LAST_BATCH_RUN, (string) \time(), false);
        }
    }

    private function unschedule(): void {
        $next = \wp_next_scheduled(self::CRON_HOOK);
        if ($next !== false) {
            \wp_unschedule_event($next, self::CRON_HOOK);
        }
    }
}

   
                                                             
  
                                                                      
                                                                         
                                                                      
                                                                      
                      
   
class Indexing_ContentProcessor implements Indexing_ContentRecordsInterface {
    private const ATTRIBUTE_RESET_DEBT = "d:0:00000000000000000000000000000000";
    public const META_INDEXED_HASH = "sole_engine_indexed_hash";
    public const ATTRIBUTES_ONLY = true;
                                                                            
                                                             
    public const META_HOLD = "sole_engine_index_hold";
    public const META_FAILURES = "sole_engine_index_failures";
       
                                                                              
                                                                              
                                                            
       
    public const META_WITHDRAWN = "sole_engine_withdrawn";
                                                                                 
                                                                               
                                                                                  
    private const VERSION_PREFIX = "\0sole-engine-fields:";
    private const PENDING_TOKEN_PREFIX = "pending:";
       
                                                            
      
                                                                              
                                                                               
                                                                               
                                                                        
                                                                               
                                                                               
                                                                     
      
                                                                            
                        
       
    public const INDEXED_FIELDS = ["post_title", "post_content", "post_excerpt"];

       
                                                                        
                                                                              
                                                                    
                                                                               
               
      
                                                                           
                                                                          
                                                                     
                                                    
                                                                                 
                                                   
      
                                                                             
                                                                              
                                                                             
                            
      
                                                    
       
    public static function deleteSelectorsFor(int $postId, bool $attributesOnly = false, bool $includeAttributes = true): array {
        if ($attributesOnly) {
            return [["source_type" => "wp_post", "entity_id" => (string) $postId,
                "field" => Indexing_SearchHitResolverInterface::FIELD_PRODUCT_ATTRIBUTES]];
        }
        $selectors = [];
        foreach (self::INDEXED_FIELDS as $field) {
            $selectors[] = ["source_type" => "wp_post", "entity_id" => (string) $postId, "field" => $field];
        }
        if ($includeAttributes) {
            $selectors[] = ["source_type" => "wp_post", "entity_id" => (string) $postId,
                "field" => Indexing_SearchHitResolverInterface::FIELD_PRODUCT_ATTRIBUTES];
        }
        return $selectors;
    }
    private const MAX_CHUNK_CHARS = 1500;

	   
                                                                    
   
                                                            
    
	public function formatAttributes( array $attributes ): ?string {
		$lines = array();
		foreach ( $attributes as $attribute ) {
			if ( ! \is_array( $attribute ) || ! isset( $attribute['visible'] ) || ! \is_bool( $attribute['visible'] ) ) {
				return null;
			}
			if ( ! $attribute['visible'] ) {
				continue;
			}
			if ( ! isset( $attribute['label'], $attribute['values'] ) || ! \is_string( $attribute['label'] ) || ! \is_array( $attribute['values'] ) ) {
				return null;
			}
			$label = $this->plainText( $attribute['label'] );
			if ( null === $label || '' === $label ) {
				return null;
			}
			$values = array();
			foreach ( $attribute['values'] as $value ) {
				if ( ! \is_string( $value ) ) {
					return null;
				}
				$text = $this->plainText( $value );
				if ( null === $text ) {
					return null;
				}
				if ( '' !== $text ) {
					$values[] = $text;
				}
			}
			if ( array() !== $values ) {
				$lines[] = $label . ': ' . \implode( ', ', $values );
			}
		}
		return \mb_substr( \implode( "\n", $lines ), 0, self::MAX_CHUNK_CHARS, 'UTF-8' );
	}

	   
                                           
   
                                               
    
	private function plainText( string $text ): ?string {
		if ( ! \mb_check_encoding( $text, 'UTF-8' ) ) {
			return null;
		}
		                                                             
		$protected = \preg_replace( '/<(?!(?:\/?[a-zA-Z]|!|\?))/u', '&lt;', $text );
		if ( ! \is_string( $protected ) ) {
			return null;
		}
		                                                                             
		$decoded = \html_entity_decode( \wp_strip_all_tags( $protected ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$normalized = \preg_replace( '/[\s\x{00A0}]+/u', ' ', $decoded );
		return \is_string( $normalized ) ? \trim( $normalized ) : null;
	}

    public static function protectedSql(string $postsAlias): string {
        return "LENGTH({$postsAlias}.post_password) > 0";
    }

       
                                                                             
                                                                              
                                                                       
       
    public static function unprotectedSql(string $postsAlias): string {
        return "LENGTH({$postsAlias}.post_password) = 0";
    }

       
                                                                              
                        
       
    public function isProtected(\WP_Post $post): bool {
        return $post->post_password !== "";
    }

    public function isPublicPostType(string $postType): bool {
        if (!\function_exists("get_post_type_object")) {
            return false;
        }
        $typeObj = \get_post_type_object($postType);
        return $typeObj !== null && $typeObj->public === true;
    }

       
                                                                            
       
    public function isIndexable(\WP_Post $post): bool {
        return $post->post_status === "publish"
            && $this->isPublicPostType($post->post_type)
            && !$this->isProtected($post);
    }

       
                       
       
    public function publicPostTypes(): array {
        if (!\function_exists("get_post_types")) {
            return [];
        }
        $types = \get_post_types(["public" => true], "names");
        return \is_array($types) ? \array_values($types) : [];
    }

       
                                                   
      
                                                                              
                                                                          
                                                   
       
    public function readFreshPost(int $postId): ?\WP_Post {
                                                            
        if ($postId <= 0 || !\function_exists("get_post")) {
            return null;
        }
        \wp_cache_delete($postId, "posts");
        \wp_cache_delete($postId, "post_meta");
        $post = \get_post($postId);
        return $post instanceof \WP_Post ? $post : null;
    }

                                                                      
                                                                        
                                                                             
                                                                            
                                                                               
                                                                           
                                                                          
                                                           
    public function computeContentHash(\WP_Post $post): string {
        return \hash("sha256", $this->encodeVersionInput($post));
    }

                                                                                
                                                                         
                                               
    public function encodeVersionInput(\WP_Post $post): string {
        $input = self::VERSION_PREFIX;
        foreach ($this->versionFields($post) as $field) {
            $input .= \strlen($field) . ":" . $field;
        }
        return $input;
    }

                                                                              
                                                               
    public function computeLegacyHash(\WP_Post $post): string {
        return \hash("sha256", \implode("\n", $this->versionFields($post)));
    }

    public function getStoredHash(int $postId): ?string {
        $value = \get_post_meta($postId, self::META_INDEXED_HASH, true);
        if (\is_string($value) && $value !== "") {
            return $value;
        }
        return null;
    }

    public function storeHash(int $postId, string $hash, bool $preserveFailures = false): void {
        \update_post_meta($postId, self::META_INDEXED_HASH, $hash);
                                                                             
                                                                             
                                                 
        if (!$preserveFailures && (\get_post_meta($postId, self::META_HOLD, true) !== "" || \get_post_meta($postId, self::META_FAILURES, true) !== "")) {
            \delete_post_meta($postId, self::META_HOLD);
            \delete_post_meta($postId, self::META_FAILURES);
        }
    }

    public function removeHash(int $postId): void {
        \delete_post_meta($postId, self::META_INDEXED_HASH);
    }

       
                                                                               
                                                                                
                                                                          
      
                                                                               
       
    public function removeHashIfStill(int $postId, string $hash): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return false;
        }
        $deleted = $wpdb->delete(
            $wpdb->postmeta,
            ["post_id" => $postId, "meta_key" => self::META_INDEXED_HASH, "meta_value" => $hash]
        );
        \wp_cache_delete($postId, "post_meta");
                                                                             
                                                                             
        \wp_cache_set_posts_last_changed();
        return $deleted !== false && ($deleted > 0 || $this->getStoredHash($postId) !== $hash);
    }

       
                                                                              
                                                                           
       
    public static function confirmationFor(string $siteId): string {
        return \hash("sha256", $siteId);
    }

       
                                                                            
                                                                                 
       
    public function removeWithdrawal(int $postId): void {
        \delete_post_meta($postId, self::META_WITHDRAWN);
    }

       
                                                                               
                                                                                
                                           
       
    public function clearWithdrawal(int $postId): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return false;
        }
        $deleted = $wpdb->delete($wpdb->postmeta, ["post_id" => $postId, "meta_key" => self::META_WITHDRAWN]);
        \wp_cache_delete($postId, "post_meta");
        return $deleted !== false;
    }

       
                                                                     
       
    public function removeAllWithdrawals(): bool {
        if (!\function_exists("delete_post_meta_by_key")) {
            return false;
        }
        if (\delete_post_meta_by_key(self::META_WITHDRAWN) !== false) {
            return true;
        }
        return !$this->anyMetaRemains(self::META_WITHDRAWN);
    }

       
                                                        
      
                                                                              
                                                                              
                                                                              
                                                                         
      
                                                                           
                                                                               
                                                               
       
    public function isWithdrawalOwed(\WP_Post $post, string $siteId): bool {
        if (!$this->isPublicPostType($post->post_type) || !$this->isProtected($post)) {
            return false;
        }
        if ($post->post_status === "auto-draft") {
            return false;
        }
        if ((array) \get_post_meta($post->ID, self::META_INDEXED_HASH, false) !== []
            || (array) \get_post_meta($post->ID, Indexing_AttributeIndexerInterface::META_VERSION, false) !== []) {
            return true;
        }
        $records = (array) \get_post_meta($post->ID, self::META_WITHDRAWN, false);
        return !\in_array(self::confirmationFor($siteId), $records, true);
    }

       
                                                                   
      
                                                                           
                                                                               
      
                                                                              
                                                                                
                                                                              
      
                                                                              
                                                                          
                                                                            
                                              
      
                                                         
       
    public function withdraw(int $postId, Indexing_EmbeddingsClientInterface $client): array {
        $token = self::PENDING_TOKEN_PREFIX . \bin2hex(\random_bytes(16));
        \update_post_meta($postId, self::META_WITHDRAWN, $token);
                                                                            
                                                                             
                                                                   
        if (!\in_array($token, (array) \get_post_meta($postId, self::META_WITHDRAWN, false), true)) {
            $this->removeWithdrawal($postId);
            return ["error" => "withdrawal_record_failed", "indexing_owed" => false];
        }
        $this->removeHash($postId);
        $receipt = new Indexing_AttributeReceipt();
        $attributeRows = (array) \get_post_meta($postId, Indexing_AttributeIndexerInterface::META_VERSION, false) !== []
            ? $receipt->rows($postId) : [];
        if ($attributeRows === null) {
            return ["error" => "attribute_receipt_read_failed", "indexing_owed" => false];
        }
        $result = $client->deleteBySelectors(self::deleteSelectorsFor($postId));
        $current = $this->readFreshPost($postId);
        if ($current !== null && !$this->isProtected($current)) {
                                                                                
                                                                             
                                                     
            $this->removeHash($postId);
            $this->removeWithdrawal($postId);
            if (($current->post_type === "product" || $attributeRows !== []) && !$receipt->ensureOwed($postId)) {
                return ["error" => "attribute_receipt_write_failed", "indexing_owed" => true];
            }
            return ["error" => $result["error"], "indexing_owed" => true];
        }
        if ($result["error"] === null && $result["site_id"] !== null && $result["site_id"] === $client->currentSiteId()) {
            foreach ($attributeRows as $row) {
                if (!$receipt->removeObserved($postId, $row)) {
                    return ["error" => "attribute_receipt_remove_failed", "indexing_owed" => false];
                }
            }
            $this->confirmWithdrawal($postId, $token, self::confirmationFor($result["site_id"]));
        }
        return ["error" => $result["error"], "indexing_owed" => false];
    }

       
                                                                  
      
                                                                          
                                                                             
                                                       
      
                                                                        
                                              
       
    public function discardSendIfProtected(int $postId): bool {
        $current = $this->readFreshPost($postId);
        if ($current === null || !$this->isProtected($current)) {
            return false;
        }
        $this->removeHash($postId);
        $this->removeWithdrawal($postId);
        return true;
    }

       
                                                                               
                                                                             
                                                                                
                                       
       
    private function confirmWithdrawal(int $postId, string $token, string $confirmation): void {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return;
        }
        $wpdb->update(
            $wpdb->postmeta,
            ["meta_value" => $confirmation],
            ["post_id" => $postId, "meta_key" => self::META_WITHDRAWN, "meta_value" => $token]
        );
        \wp_cache_delete($postId, "post_meta");
    }

       
                                                                             
                                                                        
                                                                               
                                                                             
                                                                       
                                                                    
       
    public function removeAllHashes(): bool {
                                                                              
                                                                           
          
                                                                        
                                                                            
                                                                              
                                                  
          
                                                                               
                                                                                 
                                                            
        if (!\function_exists("delete_post_meta_by_key")) {
            return false;
        }
        if (\delete_post_meta_by_key(self::META_INDEXED_HASH) !== false) {
            return true;
        }
        return !$this->anyReceiptRemains();
    }

       
                                                                        
                                                                              
                  
       
    public function removeAllHashesWasEffective(): bool {
        return !$this->anyReceiptRemains();
    }

       
                                                                            
                                                                             
                                           
       
    public function removeAllMetaKey(string $metaKey): bool {
        if (!\function_exists("delete_post_meta_by_key")) {
            return false;
        }
        if (\delete_post_meta_by_key($metaKey) !== false) {
            return true;
        }
        return !$this->anyMetaRemains($metaKey);
    }

    public function resetAttributeReceipts(): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->posts, $wpdb->postmeta) || !\method_exists($wpdb, "query")) {
            return false;
        }
                                                                                  
        $sql = $wpdb->prepare(
            "UPDATE %i pm INNER JOIN %i p ON p.ID = pm.post_id SET pm.meta_value = %s
             WHERE pm.meta_key = %s AND p.post_type = 'product'",
            $wpdb->postmeta,
            $wpdb->posts,
            self::ATTRIBUTE_RESET_DEBT,
            Indexing_AttributeIndexerInterface::META_VERSION
        );
        if (!\is_string($sql)) {
            return false;
        }
        $deleted = $wpdb->query($sql);
        \wp_cache_set_posts_last_changed();
        if ($deleted === false) {
            return false;
        }
        return !$this->attributeReceiptsMayNeedReset();
    }

    public function attributeReceiptsMayNeedReset(): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->posts, $wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return true;
        }
        $probe = $wpdb->prepare(
            "SELECT EXISTS(SELECT 1 FROM %i pm INNER JOIN %i p ON p.ID = pm.post_id
             WHERE pm.meta_key = %s AND p.post_type = 'product'
             AND (pm.meta_value IS NULL OR BINARY pm.meta_value <> BINARY %s))",
            $wpdb->postmeta,
            $wpdb->posts,
            Indexing_AttributeIndexerInterface::META_VERSION,
            self::ATTRIBUTE_RESET_DEBT
        );
        if (!\is_string($probe)) {
            return true;
        }
        return $wpdb->get_var($probe) !== "0";
    }

    public function metaKeyMayRemain(string $metaKey): bool {
        return $this->anyMetaRemains($metaKey);
    }

       
                                                          
      
                                                                                
                                                                             
                                                                        
                                                                              
                                                                             
                                                                              
                                                                          
                                                                   
       
    private function anyReceiptRemains(): bool {
        return $this->anyMetaRemains(self::META_INDEXED_HASH);
    }

       
                                                               
       
    private function anyMetaRemains(string $metaKey): bool {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return true;
        }
                                                                                 
          
                                                                                
                                                        
          
                                                                               
                                                                                 
                                                            
                                                                              
                                                                                
                                                                                 
                                                                              
                                                         
                                                                               
                                                                            
                                                                                  
                                                     
          
                                                                          
                                                                               
                                                                               
                                                                           
                                     
          
                                                                             
                                                                       
                                                                               
                                                                                
                                                                                 
               
          
                                                                                
                                                                             
                                                                      
          
                                                                             
                                                                                
                                                                           
                                                                                  
                                
        $sql = $wpdb->prepare(
            "SELECT EXISTS(SELECT 1 FROM {$wpdb->postmeta} WHERE meta_key = %s)",
            [$metaKey]
        );
        if (!\is_string($sql)) {
            return true;
        }
        $exists = $wpdb->get_var($sql);
        if ($exists === null) {
            return true;
        }
        return $exists !== "0";
    }

    public function needsIndexing(\WP_Post $post): bool {
        $current = $this->computeContentHash($post);
        $stored = $this->getStoredHash($post->ID);
                                                                               
        return $stored !== $current && $stored !== $this->computeLegacyHash($post);
    }

       
                                          
      
                                                                        
       
    public function chunkPost(\WP_Post $post): array {
        $chunks = [];
        $ord = 0;

        $title = $this->stripHtml($post->post_title);
        if ($title !== "") {
            $chunks[] = ["field" => "post_title", "chunk_ord" => $ord, "text" => $title];
            $ord++;
        }

        $content = $this->stripHtml($post->post_content);
        if ($content !== "") {
            $contentChunks = $this->chunkText($content);
            foreach ($contentChunks as $chunk) {
                $chunks[] = ["field" => "post_content", "chunk_ord" => $ord, "text" => $chunk];
                $ord++;
            }
        }

        $excerpt = $this->stripHtml($post->post_excerpt);
        if ($excerpt !== "") {
            $chunks[] = ["field" => "post_excerpt", "chunk_ord" => $ord, "text" => $excerpt];
        }

        return $chunks;
    }

       
                                                           
      
                                                              
       
    public function buildChunkPayload(\WP_Post $post, string $contentVersion): array {
        $rawChunks = $this->chunkPost($post);
        $apiChunks = [];
        foreach ($rawChunks as $chunk) {
            $apiChunks[] = [
                "source_type" => "wp_post",
                "entity_id" => (string) $post->ID,
                "field" => $chunk["field"],
                "chunk_ord" => $chunk["chunk_ord"],
                "content_version" => $contentVersion,
                "text" => $chunk["text"],
            ];
        }
        return $apiChunks;
    }

                                                
    private function versionFields(\WP_Post $post): array {
        return [
            $this->stripHtml($post->post_title),
            $this->stripHtml($post->post_content),
            $this->stripHtml($post->post_excerpt),
        ];
    }

    private function stripHtml(string $text): string {
        return \trim(\wp_strip_all_tags($text));
    }

       
                                                                     
      
                       
       
    private function chunkText(string $text): array {
        $paragraphs = \preg_split('/\n{2,}/', $text);
        if ($paragraphs === false) {
            $paragraphs = [$text];
        }
        $paragraphs = \array_values(\array_filter(\array_map("trim", $paragraphs), function (string $p): bool {
            return $p !== "";
        }));

        $result = [];
        foreach ($paragraphs as $paragraph) {
            if (\mb_strlen($paragraph) <= self::MAX_CHUNK_CHARS) {
                $result[] = $paragraph;
                continue;
            }
            $sentences = $this->splitSentences($paragraph);
            foreach ($sentences as $sentence) {
                if (\mb_strlen($sentence) <= self::MAX_CHUNK_CHARS) {
                    $result[] = $sentence;
                } else {
                    $hardParts = $this->hardSplit($sentence);
                    foreach ($hardParts as $part) {
                        $result[] = $part;
                    }
                }
            }
        }
        return $result;
    }

       
                                                                
      
                       
       
    private function splitSentences(string $text): array {
        $parts = \preg_split('/(?<=[.!?\x{3002}\x{FF01}\x{FF1F}])\s+/u', $text);
        if ($parts === false) {
            return [$text];
        }
        return \array_values(\array_filter(\array_map("trim", $parts), function (string $s): bool {
            return $s !== "";
        }));
    }

       
                                                                            
      
                       
       
    private function hardSplit(string $text): array {
        $parts = [];
        $remaining = $text;
        while (\mb_strlen($remaining) > self::MAX_CHUNK_CHARS) {
            $chunk = \mb_substr($remaining, 0, self::MAX_CHUNK_CHARS);
            $lastSpace = \mb_strrpos($chunk, " ");
            $minPos = (int) (self::MAX_CHUNK_CHARS * 0.5);
            if ($lastSpace !== false && $lastSpace >= $minPos) {
                $parts[] = \mb_substr($remaining, 0, $lastSpace);
                $remaining = \ltrim(\mb_substr($remaining, $lastSpace));
            } else {
                $parts[] = $chunk;
                $remaining = \ltrim(\mb_substr($remaining, self::MAX_CHUNK_CHARS));
            }
        }
        if ($remaining !== "") {
            $parts[] = $remaining;
        }
        return $parts;
    }
}

   
                                                          
   
final class Indexing_ControlReply implements Indexing_ControlReplyInterface {
    private bool $successful;
    private array $payload;

    public function __construct(bool $successful, array $payload) {
        $this->successful = $successful;
        $this->payload = $payload;
    }

    public function isSuccessful(): bool {
        return $this->successful;
    }

    public function payload(): array {
        return $this->payload;
    }
}

                                                                               
final class Indexing_ReconciliationFields implements Indexing_ReconciliationFieldsInterface {
                                                                                    
    private const MAX_POST_BYTES = 1048576;
    private const MAX_FIELD_CHUNKS = 640;
    private const MAX_BREAK_MARKERS = 2560;
    private Indexing_ContentRecordsInterface $processor;
    private Indexing_WooAttributesInterface $attributes;

    public function __construct(Indexing_ContentRecordsInterface $processor, Indexing_WooAttributesInterface $attributes) {
        $this->processor = $processor;
        $this->attributes = $attributes;
    }

    public function fields(\WP_Post $post, ?string $attributeSnapshot, ?string $receipt, bool $receiptRead): ?array {
        if ($post->ID <= 0 || !$this->processor->isIndexable($post)) {
            return null;
        }
        $id = (string) $post->ID;
        $ordinals = \array_fill_keys(Indexing_ContentProcessor::INDEXED_FIELDS, []);
        $bytes = \strlen($post->post_title) + \strlen($post->post_content) + \strlen($post->post_excerpt);
        $versions = [];
        if ($receiptRead && $bytes <= self::MAX_POST_BYTES && $this->canNormalizeAndChunk($post)) {
            $current = $this->processor->computeContentHash($post);
            $versions[] = $current;
            $legacy = $this->processor->computeLegacyHash($post);
            if ($legacy !== $current && $receipt === $legacy) {
                $versions[] = $legacy;
            }
            foreach ($this->processor->chunkPost($post) as $chunk) {
                $ordinals[$chunk['field']][] = $chunk['chunk_ord'];
            }
        }
        $fields = [];
        foreach ($ordinals as $field => $values) {
            $expectation = ['kind' => 'unknown'];
            if ($versions !== [] && \count($values) <= self::MAX_FIELD_CHUNKS) {
                $expectation = $values === [] ? ['kind' => 'empty']
                    : ['kind' => 'known', 'ordinals' => $values, 'versions' => $versions, 'complete' => true];
            }
            $fields[] = ['source_type' => 'wp_post', 'entity_id' => $id, 'field' => $field, 'expectation' => $expectation];
        }
        if ($post->post_type === 'product') {
            $expectation = ['kind' => 'unknown'];
            if ($attributeSnapshot !== null && \mb_check_encoding($attributeSnapshot, 'UTF-8') && \mb_strlen($attributeSnapshot, 'UTF-8') <= 1500) {
                $expectation = $attributeSnapshot === '' ? ['kind' => 'empty']
                    : ['kind' => 'known', 'ordinals' => [0], 'versions' => [$this->attributes->version($attributeSnapshot)], 'complete' => true];
            }
            $fields[] = ['source_type' => 'wp_post', 'entity_id' => $id,
                'field' => Indexing_SearchHitResolverInterface::FIELD_PRODUCT_ATTRIBUTES, 'expectation' => $expectation];
        }
        return $fields;
    }

                                                                              
                                                                              
    private function canNormalizeAndChunk(\WP_Post $post): bool {
        $markers = 0;
        foreach ([$post->post_title, $post->post_content, $post->post_excerpt] as $text) {
            if (!\mb_check_encoding($text, 'UTF-8')) {
                return false;
            }
            foreach (["\n", '.', '!', '?', '。', '！', '？'] as $marker) {
                $markers += \substr_count($text, $marker);
                if ($markers > self::MAX_BREAK_MARKERS) {
                    return false;
                }
            }
                                                                             
                                                                        
            if (\preg_replace('@<(script|style)[^>]*?>.*?</\\1>@si', '', $text) === null) {
                return false;
            }
        }
        return true;
    }
}

                                                                              
final class Indexing_ProtectionListReader implements Indexing_ProtectionListReaderInterface {
	                                                                 
	public function read(): ?array {
		global $wpdb;
		if ( ! \is_object( $wpdb ) || ! isset( $wpdb->posts ) || ! \is_string( $wpdb->posts )
			|| \preg_match( '/\A[A-Za-z0-9_$]+\z/', $wpdb->posts ) !== 1
			|| ! \method_exists( $wpdb, 'prepare' ) || ! \method_exists( $wpdb, 'query' )
			|| ! \method_exists( $wpdb, 'remove_placeholder_escape' ) ) {
			return null;
		}

		                                                                            
		$sql          = $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_status = %s"
				. ' AND ' . Indexing_ContentProcessor::unprotectedSql( $wpdb->posts ) . ' ORDER BY ID ASC LIMIT 18446744073709551615',
			array( 'publish' )
		);
		if ( ! \is_string( $sql ) ) {
			return null;
		}

		                                                                             
		$count = $wpdb->query( $sql );
		if ( ! \is_int( $count ) || $count < 0 || ! isset( $wpdb->last_error )
			|| ! \is_string( $wpdb->last_error ) || '' !== $wpdb->last_error
			|| ! isset( $wpdb->last_query ) || $wpdb->last_query !== $wpdb->remove_placeholder_escape( $sql )
			|| ! isset( $wpdb->last_result ) || ! \is_array( $wpdb->last_result )
			|| \count( $wpdb->last_result ) !== $count ) {
			return null;
		}

		$ids      = array();
		$previous = 0;
		foreach ( $wpdb->last_result as $row ) {
			if ( ! \is_object( $row ) || ! isset( $row->ID ) || ( ! \is_string( $row->ID ) && ! \is_int( $row->ID ) ) ) {
				return null;
			}
			$id = \filter_var( $row->ID, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
			if ( ! \is_int( $id ) || (string) $id !== (string) $row->ID || $id <= $previous ) {
				return null;
			}
			$ids[]    = $id;
			$previous = $id;
		}
		return $ids;
	}
}

final class Indexing_ReconciliationList implements Indexing_ReconciliationListInterface {
                         
    private array $ids;
    private string $scope;

                                
    public function __construct(array $ids, string $scope) {
        $this->ids = $ids;
        $this->scope = $scope;
    }

    public function ids(): array { return $this->ids; }
    public function scope(): string { return $this->scope; }
}

final class Indexing_ReconciliationOptions implements Indexing_ReconciliationOptionsInterface {
    private const NAMES = ['sole_engine_debug_mode', 'sole_engine_endpoint', 'sole_engine_user_key', 'sole_engine_semantic_enabled'];

    public function matches(): bool {
        global $wpdb;
        if (!\function_exists('get_option') || !\is_object($wpdb) || !isset($wpdb->options) || !\is_string($wpdb->options)
            || \preg_match('/\A[A-Za-z0-9_$]+\z/', $wpdb->options) !== 1
            || !\method_exists($wpdb, 'prepare') || !\method_exists($wpdb, 'query') || !\method_exists($wpdb, 'remove_placeholder_escape')) {
            return false;
        }
        $table = $wpdb->options;
        $sql = $wpdb->prepare("SELECT option_name, option_value FROM {$table} WHERE option_name IN (%s, %s, %s, %s) LIMIT 4", self::NAMES);
        if (!\is_string($sql)) {
            return false;
        }
        $count = $wpdb->query($sql);
        if (!\is_int($count) || $count < 0 || !isset($wpdb->last_error) || $wpdb->last_error !== ''
            || !isset($wpdb->last_query) || $wpdb->last_query !== $wpdb->remove_placeholder_escape($sql)
            || !isset($wpdb->last_result) || !\is_array($wpdb->last_result) || \count($wpdb->last_result) !== $count
            || !isset($wpdb->options) || $wpdb->options !== $table) {
            return false;
        }
        $stored = [];
        foreach ($wpdb->last_result as $row) {
            if (!\is_object($row) || !isset($row->option_name, $row->option_value)
                || !\is_string($row->option_name) || !\is_string($row->option_value)
                || !\in_array($row->option_name, self::NAMES, true) || \array_key_exists($row->option_name, $stored)) {
                return false;
            }
            $stored[$row->option_name] = $row->option_value;
        }
                                                                               
        foreach (self::NAMES as $name) {
            $absent = new \stdClass();
            $value = \get_option($name, $absent);
            if (\array_key_exists($name, $stored) ? !\is_string($value) || $value !== $stored[$name] : $value !== $absent) {
                return false;
            }
        }
        return true;
    }
}

final class Indexing_ReconciliationListReader implements Indexing_ReconciliationListReaderInterface {
    private Indexing_ProtectionListReaderInterface $reader;
    private Indexing_ReconciliationEmbeddingsInterface $client;
    private Config_StoreInterface $config;
    private Indexing_ReconciliationOptionsInterface $options;

    public function __construct(Indexing_ProtectionListReaderInterface $reader, Indexing_ReconciliationEmbeddingsInterface $client, Config_StoreInterface $config, ?Indexing_ReconciliationOptionsInterface $options = null) {
        $this->reader = $reader;
        $this->client = $client;
        $this->config = $config;
        $this->options = $options ?? new Indexing_ReconciliationOptions();
    }

    public function read(): ?Indexing_ReconciliationListInterface {
        $before = $this->scope();
        if ($before === null) {
            return null;
        }
        $ids = $this->reader->read();
        if ($ids === null) {
            return null;
        }
        $after = $this->scope();
        if ($after === null || !\hash_equals($before, $after)) {
            return null;
        }
        return new Indexing_ReconciliationList($ids, $before);
    }

    private function scope(): ?string {
        if (!\function_exists('get_current_blog_id')) {
            return null;
        }
        $blog = \get_current_blog_id();
        if (!$this->config->isSemanticEnabled()) {
            return null;
        }
        $endpoint = $this->config->getEndpoint();
        $key = $this->config->getUserKey();
        if ($endpoint === null || $endpoint === '' || $key === null || $key === '') {
            return null;
        }
        $site = $this->client->currentReconciliationSiteId();
        if ($site === null || $site === '' || !$this->options->matches() || !$this->routeStillUsable($endpoint, $key)
            || \get_current_blog_id() !== $blog) {
            return null;
        }
        return Indexing_InitialObservation::binding($endpoint, $key, $site);
    }

    private function routeStillUsable(string $endpoint, string $key): bool {
        return $this->config->isSemanticEnabled() && $this->config->getEndpoint() === $endpoint && $this->config->getUserKey() === $key;
    }
}

                                                               
final class Indexing_ReconciliationSource implements Indexing_ReconciliationSourceInterface {
    private \WP_Post $post;
    private ?string $receipt;
    private bool $receiptRead;

    public function __construct(\WP_Post $post, ?string $receipt, bool $receiptRead) {
        $this->post = $post;
        $this->receipt = $receipt;
        $this->receiptRead = $receiptRead;
    }

    public function post(): \WP_Post { return $this->post; }
    public function receipt(): ?string { return $this->receipt; }
    public function receiptRead(): bool { return $this->receiptRead; }
}

                                                                                  
final class Indexing_ReconciliationSourceReader implements Indexing_ReconciliationSourceReaderInterface {
    private const MAX_POST_BYTES = 1048576;
    private const MAX_RECEIPT_BYTES = 64;

    public function read(int $postId): ?Indexing_ReconciliationSourceInterface {
        global $wpdb;
        if ($postId <= 0 || !\function_exists('get_current_blog_id') || !\is_object($wpdb) || !\method_exists($wpdb, 'get_blog_prefix')
            || !isset($wpdb->posts, $wpdb->postmeta) || !\is_string($wpdb->posts) || !\is_string($wpdb->postmeta)
            || \preg_match('/\A[A-Za-z0-9_$]+\z/', $wpdb->posts) !== 1
            || \preg_match('/\A[A-Za-z0-9_$]+\z/', $wpdb->postmeta) !== 1) {
            return null;
        }
        $blog = \get_current_blog_id();
        $posts = $wpdb->posts;
        $meta = $wpdb->postmeta;
        if (!$this->sameTables($wpdb, $blog, $posts, $meta)) {
            return null;
        }
                                                                             
        $length = '(OCTET_LENGTH(CAST(post_title AS BINARY)) + OCTET_LENGTH(CAST(post_content AS BINARY)) + OCTET_LENGTH(CAST(post_excerpt AS BINARY)))';
        $sql = "SELECT ID, post_type, post_status, CASE WHEN {$length} <= " . self::MAX_POST_BYTES . " THEN CAST(post_title AS BINARY) ELSE NULL END AS post_title, "
            . "CASE WHEN {$length} <= " . self::MAX_POST_BYTES . " THEN CAST(post_content AS BINARY) ELSE NULL END AS post_content, "
            . "CASE WHEN {$length} <= " . self::MAX_POST_BYTES . " THEN CAST(post_excerpt AS BINARY) ELSE NULL END AS post_excerpt "
            . "FROM {$posts} WHERE ID = %d AND post_status = %s AND " . Indexing_ContentProcessor::unprotectedSql($posts) . ' LIMIT 1';
        $rows = $this->query($wpdb, $sql, [$postId, 'publish']);
        if ($rows === null || \count($rows) !== 1 || !\is_object($rows[0])) {
            return null;
        }
        $row = $rows[0];
        if (!isset($row->ID, $row->post_type, $row->post_status, $row->post_title, $row->post_content, $row->post_excerpt)
            || (!\is_string($row->ID) && !\is_int($row->ID)) || (string) $row->ID !== (string) $postId
            || !\is_string($row->post_type) || $row->post_type === '' || $row->post_status !== 'publish'
            || !\is_string($row->post_title) || !\is_string($row->post_content) || !\is_string($row->post_excerpt)
            || !\mb_check_encoding($row->post_title, 'UTF-8') || !\mb_check_encoding($row->post_content, 'UTF-8') || !\mb_check_encoding($row->post_excerpt, 'UTF-8')
            || \strlen($row->post_title) + \strlen($row->post_content) + \strlen($row->post_excerpt) > self::MAX_POST_BYTES) {
            return null;
        }
                                                                                      
        $post = new \WP_Post((object) ['ID' => $postId, 'post_type' => $row->post_type, 'post_status' => $row->post_status,
            'post_password' => '', 'post_title' => $row->post_title, 'post_content' => $row->post_content, 'post_excerpt' => $row->post_excerpt]);
        if (!$this->sameTables($wpdb, $blog, $posts, $meta)) {
            return null;
        }
        $sql = "SELECT DISTINCT CASE WHEN OCTET_LENGTH(meta_value) <= " . self::MAX_RECEIPT_BYTES . " THEN CAST(meta_value AS BINARY) ELSE NULL END AS receipt FROM {$meta} WHERE post_id = %d AND meta_key = %s AND BINARY meta_key = BINARY %s LIMIT 2";
        $receipts = $this->query($wpdb, $sql, [$postId, Indexing_ContentProcessor::META_INDEXED_HASH, Indexing_ContentProcessor::META_INDEXED_HASH]);
        if (!$this->sameTables($wpdb, $blog, $posts, $meta)) {
            return null;
        }
        $receipt = null;
        $receiptRead = $receipts !== null && \count($receipts) <= 1;
        if ($receiptRead && $receipts !== []) {
            if (!\is_object($receipts[0]) || !isset($receipts[0]->receipt) || !\is_string($receipts[0]->receipt)
                || \preg_match('/\A[0-9a-f]{64}\z/', $receipts[0]->receipt) !== 1) {
                $receiptRead = false;
            } else {
                $receipt = $receipts[0]->receipt;
            }
        }
        return new Indexing_ReconciliationSource($post, $receipt, $receiptRead);
    }

                                                                                 
    private function sameTables(object $wpdb, int $blog, string $posts, string $meta): bool {
        if (!\function_exists('get_current_blog_id') || !isset($wpdb->posts, $wpdb->postmeta) || $wpdb->posts !== $posts || $wpdb->postmeta !== $meta
            || \get_current_blog_id() !== $blog) {
            return false;
        }
        $prefix = $wpdb->get_blog_prefix($blog);
        return \is_string($prefix) && $posts === $prefix . 'posts' && $meta === $prefix . 'postmeta';
    }

                                                                                  
    private function query(object $wpdb, string $sql, array $arguments): ?array {
        if (!\method_exists($wpdb, 'prepare') || !\method_exists($wpdb, 'query') || !\method_exists($wpdb, 'remove_placeholder_escape')) {
            return null;
        }
        $prepared = $wpdb->prepare($sql, $arguments);
        if (!\is_string($prepared)) {
            return null;
        }
        $count = $wpdb->query($prepared);
        if (!\is_int($count) || $count < 0 || !isset($wpdb->last_error) || $wpdb->last_error !== ''
            || !isset($wpdb->last_query) || $wpdb->last_query !== $wpdb->remove_placeholder_escape($prepared)
            || !isset($wpdb->last_result) || !\is_array($wpdb->last_result) || \count($wpdb->last_result) !== $count) {
            return null;
        }
        return $wpdb->last_result;
    }
}

   
                                                                       
                                                             
  
                                                                       
                                                                       
                                                             
   
final class Indexing_EmbeddingsClient implements Indexing_ObservedEmbeddingsInterface, Indexing_ReconciliationEmbeddingsInterface, Indexing_ReconciliationCompareInterface {
                                                                           
                                                                          
                                                                           
                                                                         
                                                                         
    private const ERROR_PARTIAL_FAILURE = "provider_error";
                                                                           
                                                                            
                                                                         
                                                                            
    private const ERROR_SPACE_HTTP = "space_http_error";
    private const ERROR_SPACE_INVALID = "space_response_invalid";
    private const MAX_LIST_BYTES = 4000000;

    private Config_StoreInterface $configStore;
    private Engine_SiteIdResolverInterface $siteIdResolver;
    private Engine_TransportInterface $transport;
                                                                             
                                                                         
    private Engine_TransportInterface $singleAttemptTransport;
    private Engine_TransportInterface $pendingTransport;
    private Diagnostics_StoreInterface $diagnostics;
                                                                             
                                                                              
                                                                       
                                                                            
                                                
    private Http_ClientInterface $httpClient;
    private Indexing_ReconciliationOptionsInterface $reconciliationOptions;

    public function __construct(
        Config_StoreInterface $configStore,
        Http_ClientInterface $httpClient,
        Diagnostics_StoreInterface $diagnostics,
        ?Indexing_ReconciliationOptionsInterface $reconciliationOptions = null
    ) {
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
        $this->reconciliationOptions = $reconciliationOptions ?? new Indexing_ReconciliationOptions();
        $this->siteIdResolver = new Engine_SiteIdResolver();
        $this->httpClient = $httpClient;
        $this->transport = new Engine_Transport($httpClient, $configStore, $diagnostics);
        $this->singleAttemptTransport = new Engine_Transport($httpClient, $configStore, $diagnostics, 1);
        $this->pendingTransport = new Engine_Transport($httpClient, $configStore, $diagnostics, null, false, false, true, false);
    }

       
                                                          
      
                                                                                                                      
                                                                              
       
    public function indexChunks(array $chunks, ?string $expectedSite = null): array {
        return $this->sendChunks($chunks, $expectedSite);
    }

    public function indexObservedChunks(array $chunks, string $expectedScope): array {
        $matched = false;
                                                                               
        $result = $this->sendChunks($chunks, null, static function (string $endpoint, string $userKey, string $site) use ($expectedScope, &$matched): void {
            $matched = Indexing_InitialObservation::binding($endpoint, $userKey, $site) === $expectedScope;
        });
        return $result + ["scope_matched" => $matched];
    }

    public function reconciliationSiteDiverges(): bool {
        if (!\defined('WP_HOME')) {
            return false;
        }
        $stored = \get_option('home');
        $configured = \constant('WP_HOME');
                                                                                
                                                   
        global $wpdb;
        if (\is_object($wpdb) && isset($wpdb->options) && \method_exists($wpdb, 'get_var') && \method_exists($wpdb, 'prepare')) {
            $stored = $wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s LIMIT 1", 'home'));
        }
        $normalizer = new Engine_SiteIdNormalizer();
        return \is_string($stored) && \trim($stored) !== '' && \is_string($configured)
            && $normalizer->normalize($configured) !== $normalizer->normalize($stored);
    }

    public function currentReconciliationSiteId(): ?string {
        global $wpdb;
        if (!\function_exists('get_current_blog_id') || !\is_object($wpdb) || !isset($wpdb->options) || !\is_string($wpdb->options)
            || \preg_match('/\A[A-Za-z0-9_$]+\z/', $wpdb->options) !== 1
            || !\method_exists($wpdb, 'prepare') || !\method_exists($wpdb, 'query')
            || !\method_exists($wpdb, 'remove_placeholder_escape')) {
            return null;
        }
        $blog = \get_current_blog_id();
        $table = $wpdb->options;
        $sql = $wpdb->prepare("SELECT option_value FROM {$table} WHERE option_name = %s LIMIT 1", 'home');
        if (!\is_string($sql)) {
            return null;
        }
                                                                       
        $count = $wpdb->query($sql);
        if ($count !== 1 || !isset($wpdb->last_error) || $wpdb->last_error !== ''
            || !isset($wpdb->last_query) || $wpdb->last_query !== $wpdb->remove_placeholder_escape($sql)
            || !isset($wpdb->last_result) || !\is_array($wpdb->last_result) || \count($wpdb->last_result) !== 1
            || !isset($wpdb->last_result[0]) || !\is_object($wpdb->last_result[0]) || !isset($wpdb->last_result[0]->option_value)
            || !\is_string($wpdb->last_result[0]->option_value) || \trim($wpdb->last_result[0]->option_value) === '') {
            return null;
        }
        $home = $wpdb->last_result[0]->option_value;
        $parts = \wp_parse_url($home);
        if (!\is_array($parts) || !isset($parts['scheme'], $parts['host'])
            || !\is_string($parts['scheme']) || !\in_array(\strtolower($parts['scheme']), ['http', 'https'], true)
            || !\is_string($parts['host']) || $parts['host'] === '' || \preg_match('/\s/', $parts['host']) !== 0) {
            return null;
        }
                                                                              
        if (\defined('WP_HOME')) {
            $configuredHome = \constant('WP_HOME');
            $normalizer = new Engine_SiteIdNormalizer();
            if (!\is_string($configuredHome) || $normalizer->normalize($configuredHome) !== $normalizer->normalize($home)) {
                return null;
            }
        }
        $reader = new class($home) implements Engine_SiteIdentityReaderInterface {
            private string $home;
            public function __construct(string $home) { $this->home = $home; }
            public function readPersistedHome(): ?string { return $this->home; }
        };
        $site = (new Engine_SiteIdResolver($reader))->resolve('');
        if (\get_current_blog_id() !== $blog || !isset($wpdb->options) || $wpdb->options !== $table) {
            return null;
        }
        return $site;
    }

    public function submitReconciliation(Indexing_ReconciliationListInterface $list, string $day): array {
        $ids = \array_map('strval', $list->ids());
                                                                    
        if ($ids === []) {
            return ['error' => 'reconciliation_list_empty'];
        }
        $payload = \json_encode(['mode' => 'reconcile', 'day' => $day, 'ids' => $ids]);
        if (!\is_string($payload)) {
            return ['error' => 'reconciliation_list_too_large'];
        }
        $route = $this->scopedRoute($list->scope());
        if ($route === null) {
            return ['error' => 'reconciliation_scope_changed'];
        }
        if (!($this->httpClient instanceof Http_NoRedirectClientInterface)) {
            return ['error' => 'scoped_transport_unavailable'];
        }
                                                                 
        $body = ['user_key' => $route['key'], 'site_id' => $route['site'], 'task' => 'reconcile', 'payload' => $payload];
                                                                               
                                                                               
        if (\strlen((string) \json_encode($body)) > self::MAX_LIST_BYTES) {
            return ['error' => 'reconciliation_list_too_large'];
        }
        try {
            $response = $this->httpClient->postJsonNoRedirect(\rtrim($route['endpoint'], '/') . '/v1/tasks/submit', $body);
        } catch (\Throwable $exception) {
            return ['error' => Engine_TransportInterface::ERROR_NETWORK];
        }
        if ($response->getError() !== null) {
            return ['error' => Engine_TransportInterface::ERROR_NETWORK];
        }
        $decoded = \json_decode($response->getBody());
        if (!($decoded instanceof \stdClass)) {
            return ['error' => Engine_TransportInterface::ERROR_API_INVALID];
        }
        if (isset($decoded->error->code) && \is_string($decoded->error->code) && $decoded->error->code !== '') {
            return ['error' => $decoded->error->code];
        }
        if ($response->getStatus() < 200 || $response->getStatus() >= 300 || ($decoded->was_accepted ?? null) !== true
            || !isset($decoded->job_id) || !\is_string($decoded->job_id) || $decoded->job_id === '') {
            return ['error' => Engine_TransportInterface::ERROR_API_INVALID];
        }
        return ['error' => null];
    }

    public function compareReconciliationFields(array $fields, string $expectedScope): array {
        $evidence = $this->comparisonEvidence($fields);
        if ($evidence === null) {
            return ["fields" => null, "error" => "reconciliation_invalid_evidence"];
        }
        $route = $this->scopedRoute($expectedScope);
        if ($route === null) {
            return ["fields" => null, "error" => "reconciliation_scope_changed"];
        }
        if (!($this->httpClient instanceof Http_NoRedirectClientInterface)) {
            return ['fields' => null, 'error' => 'scoped_transport_unavailable'];
        }
        try {
                                                                                           
            $response = $this->httpClient->postJsonNoRedirect(\rtrim($route['endpoint'], '/') . '/v1/embeddings/reconcile/compare', [
                'user_key' => $route['key'], 'site_id' => $route['site'], 'fields' => $evidence,
            ]);
        } catch (\Throwable $exception) {
            return ['fields' => null, 'error' => Engine_TransportInterface::ERROR_NETWORK];
        }
        if ($this->scopedRoute($expectedScope) !== $route) {
            return ['fields' => null, 'error' => 'reconciliation_scope_changed'];
        }
        if ($response->getError() !== null) {
            return ['fields' => null, 'error' => Engine_TransportInterface::ERROR_NETWORK];
        }
        $decoded = \json_decode($response->getBody());
        if (!($decoded instanceof \stdClass)) {
            return ['fields' => null, 'error' => Engine_TransportInterface::ERROR_API_INVALID];
        }
        if (isset($decoded->error) && $decoded->error instanceof \stdClass
            && isset($decoded->error->code) && \is_string($decoded->error->code) && $decoded->error->code !== '') {
            return ['fields' => null, 'error' => $decoded->error->code];
        }
        if ($response->getStatus() < 200 || $response->getStatus() >= 300 || ($decoded->was_accepted ?? null) !== true
            || !\property_exists($decoded, 'error') || $decoded->error !== null
            || !isset($decoded->fields) || !\is_array($decoded->fields)
            || \count($decoded->fields) !== \count($evidence)) {
            return ['fields' => null, 'error' => Engine_TransportInterface::ERROR_API_INVALID];
        }
        $results = [];
        foreach ($evidence as $index => $field) {
            $row = $decoded->fields[$index];
            if (!($row instanceof \stdClass) || ($row->source_type ?? null) !== $field['source_type']
                || ($row->entity_id ?? null) !== $field['entity_id'] || ($row->field ?? null) !== $field['field']
                || !\in_array($row->presence ?? null, ['unknown', 'empty', 'partial', 'missing', 'matched', 'inconsistent'], true)
                || !\in_array($row->verification ?? null, ['none', 'pending_verify', 'verified', 'reindex_required', 'other_version', 'uncompared'], true)) {
                return ['fields' => null, 'error' => Engine_TransportInterface::ERROR_API_INVALID];
            }
                                                                           
            $kind = $field['expectation']['kind'];
            $allowed = $kind === 'unknown' ? ['unknown'] : ($kind === 'empty' ? ['unknown', 'empty']
                : ($field['expectation']['complete'] ? ['unknown', 'missing', 'matched', 'inconsistent'] : ['unknown', 'partial']));
            if (!\in_array($row->presence, $allowed, true)) {
                return ['fields' => null, 'error' => Engine_TransportInterface::ERROR_API_INVALID];
            }
            $results[] = ['source_type' => $row->source_type, 'entity_id' => $row->entity_id, 'field' => $row->field,
                'presence' => $row->presence, 'verification' => $row->verification];
        }
        return ['fields' => $results, 'error' => null];
    }

                                                 
    private function comparisonEvidence(array $fields): ?array {
        if (!\array_is_list($fields) || \count($fields) < 1 || \count($fields) > 32) {
            return null;
        }
        $result = [];
        foreach ($fields as $field) {
            if (!\is_array($field) || ($field['source_type'] ?? null) !== 'wp_post'
                || !isset($field['entity_id']) || !\is_string($field['entity_id'])
                || \preg_match('/\A[1-9][0-9]*\z/', $field['entity_id']) !== 1
                || !\in_array($field['field'] ?? null, ['post_title', 'post_content', 'post_excerpt', 'product_attributes'], true)
                || !isset($field['expectation']) || !\is_array($field['expectation'])) {
                return null;
            }
            $expectation = $field['expectation'];
            $kind = $expectation['kind'] ?? null;
            if ($kind === 'unknown' || $kind === 'empty') {
                $expectation = ['kind' => $kind];
            } elseif ($kind === 'known' && isset($expectation['ordinals'], $expectation['versions'], $expectation['complete'])
                && \is_array($expectation['ordinals']) && \array_is_list($expectation['ordinals']) && $expectation['ordinals'] !== []
                && \is_array($expectation['versions']) && \array_is_list($expectation['versions']) && $expectation['versions'] !== []
                && \count($expectation['versions']) <= 2 && \is_bool($expectation['complete'])) {
                foreach ($expectation['ordinals'] as $ordinal) {
                    if (!\is_int($ordinal) || $ordinal < 0 || $ordinal > 9007199254740991) { return null; }
                }
                foreach ($expectation['versions'] as $version) {
                    if (!\is_string($version) || $version === '') { return null; }
                }
                if (\count(\array_unique($expectation['ordinals'])) !== \count($expectation['ordinals'])
                    || \count(\array_unique($expectation['versions'])) !== \count($expectation['versions'])) { return null; }
                $expectation = ['kind' => $kind, 'ordinals' => $expectation['ordinals'],
                    'versions' => $expectation['versions'], 'complete' => $expectation['complete']];
            } else {
                return null;
            }
            $result[] = ['source_type' => 'wp_post', 'entity_id' => $field['entity_id'],
                'field' => $field['field'], 'expectation' => $expectation];
        }
        $encoded = \json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS);
        return \is_string($encoded) && \strlen($encoded) <= 131072 ? $result : null;
    }

                                                                             
    private function sendChunks(array $chunks, ?string $expectedSite, ?\Closure $checkScope = null): array {
        $endpoint = $this->configStore->getEndpoint();
        $userKey = $this->configStore->getUserKey();
        if ($endpoint === null || $userKey === null) {
            return ["accepted_chunks" => 0, "failed_chunks" => \count($chunks), "error" => self::ERROR_CONFIG_MISSING];
        }
        $siteId = $this->currentSiteId();
        if ($expectedSite !== null && $siteId !== $expectedSite) {
            return ["accepted_chunks" => 0, "failed_chunks" => \count($chunks), "error" => "attribute_site_changed"];
        }
        $checkScope?->__invoke($endpoint, $userKey, $siteId);
        $payload = [
            "user_key" => $userKey,
            "site_id" => $siteId,
            "chunks" => $chunks,
        ];
        $response = $this->singleAttemptTransport->sendRequest(\rtrim($endpoint, "/") . "/v1/embeddings/index", $payload);
        if ($response["result"] === null) {
            return ["accepted_chunks" => 0, "failed_chunks" => \count($chunks), "error" => $response["error"]];
        }
        $decoded = $response["result"];
        $envelopeError = $this->transport->readErrorCode($decoded);
        if ($envelopeError !== null) {
            return ["accepted_chunks" => 0, "failed_chunks" => \count($chunks), "error" => $envelopeError];
        }
                                                                               
                                                                         
                                                                                
                                                                                 
                                                                                 
                                                                             
                                    
        if (
            $response["status"] < 200 || $response["status"] >= 300
            || ($decoded["was_accepted"] ?? null) !== true
            || ($decoded["error"] ?? null) !== null
        ) {
            return ["accepted_chunks" => 0, "failed_chunks" => \count($chunks), "error" => Engine_TransportInterface::ERROR_API_INVALID];
        }
                                                                                
                                                                             
                                             
        $accepted = $decoded["accepted_chunks"] ?? null;
        $failed = $decoded["failed_chunks"] ?? null;
        if (
            !\is_int($accepted) || !\is_int($failed) || $accepted < 0 || $failed < 0
            || $accepted + $failed !== \count($chunks)
        ) {
            return ["accepted_chunks" => 0, "failed_chunks" => \count($chunks), "error" => Engine_TransportInterface::ERROR_API_INVALID];
        }
                                                                              
                                                                          
                                                                              
        return [
            "accepted_chunks" => $accepted,
            "failed_chunks" => $failed,
            "error" => $failed > 0 ? self::ERROR_PARTIAL_FAILURE : null,
        ];
    }

       
                                                      
       
    public function currentSiteId(): string {
        return $this->siteIdResolver->resolve($this->transport->readHomeUrl());
    }

       
                                                        
      
                                                                               
                                                          
      
                                                                                                    
                                                                               
                                                                       
       
    public function deleteBySelectors(array $selectors, ?string $expectedSite = null): array {
        $endpoint = $this->configStore->getEndpoint();
        $userKey = $this->configStore->getUserKey();
        if ($endpoint === null || $userKey === null) {
            return ["deleted" => 0, "error" => self::ERROR_CONFIG_MISSING, "site_id" => null];
        }
        $siteId = $this->currentSiteId();
        if ($expectedSite !== null && $siteId !== $expectedSite) {
            return ["deleted" => 0, "error" => "attribute_site_changed", "site_id" => null];
        }
        $payload = [
            "user_key" => $userKey,
            "site_id" => $siteId,
            "selectors" => $selectors,
        ];
                                                                              
        $transport = $expectedSite === null ? $this->transport : $this->singleAttemptTransport;
        $response = $transport->sendRequest(\rtrim($endpoint, "/") . "/v1/embeddings/delete", $payload);
        if ($response["result"] === null) {
            return ["deleted" => 0, "error" => $response["error"], "site_id" => $siteId];
        }
        $decoded = $response["result"];
        $envelopeError = $this->transport->readErrorCode($decoded);
        if ($envelopeError !== null) {
            return ["deleted" => 0, "error" => $envelopeError, "site_id" => $siteId];
        }
        if (($decoded["was_accepted"] ?? null) !== true) {
            return ["deleted" => 0, "error" => Engine_TransportInterface::ERROR_API_INVALID, "site_id" => $siteId];
        }
        return [
            "deleted" => isset($decoded["deleted"]) && \is_int($decoded["deleted"]) ? $decoded["deleted"] : 0,
            "error" => null,
            "site_id" => $siteId,
        ];
    }

       
                                                                              
      
                                                                                                            
       
    public function fetchReindexPending(?string $cursor, int $limit): array {
        $endpoint = $this->configStore->getEndpoint();
        $userKey = $this->configStore->getUserKey();
        if ($endpoint === null || $userKey === null) {
            return ["pending_entities" => [], "next_cursor" => null, "poll_after_seconds" => 3600, "error" => self::ERROR_CONFIG_MISSING];
        }
        $payload = [
            "user_key" => $userKey,
            "site_id" => $this->siteIdResolver->resolve($this->transport->readHomeUrl()),
            "cursor" => $cursor,
            "limit" => $limit,
        ];
        $response = $this->pendingTransport->sendRequest(\rtrim($endpoint, "/") . "/v1/embeddings/reindex/pending", $payload);
        if ($response["result"] === null) {
            return ["pending_entities" => [], "next_cursor" => null, "poll_after_seconds" => 3600, "error" => $response["error"]];
        }
        $decoded = $response["result"];
        $raw = isset($response['raw_body']) && \is_string($response['raw_body']) ? \json_decode($response['raw_body']) : null;
        $envelopeError = $this->transport->readErrorCode($decoded);
        if ($envelopeError !== null) {
            if ($response['status'] === 401 && $envelopeError === 'user_key_invalid' && $raw instanceof \stdClass
                && ($raw->was_accepted ?? null) === false && isset($raw->error) && $raw->error instanceof \stdClass
                && ($raw->error->code ?? null) === 'user_key_invalid') {
                $this->diagnostics->recordCredentialEvidence($userKey, 'invalid', \gmdate('c'));
            }
            return ["pending_entities" => [], "next_cursor" => null, "poll_after_seconds" => 3600, "error" => $envelopeError];
        }
                                                                              
        if ($response["status"] < 200 || $response["status"] >= 300 || ($decoded["was_accepted"] ?? null) !== true
            || ($decoded["error"] ?? null) !== null || !isset($decoded["pending_entities"]) || !\is_array($decoded["pending_entities"]) || !\array_is_list($decoded["pending_entities"])
            || !($raw instanceof \stdClass) || !isset($raw->pending_entities) || !\is_array($raw->pending_entities)
            || (isset($decoded["next_cursor"]) && (!\is_string($decoded["next_cursor"]) || !$this->validPendingCursor($decoded["next_cursor"])))) {
            return ["pending_entities" => [], "next_cursor" => null, "poll_after_seconds" => 3600, "error" => Engine_TransportInterface::ERROR_API_INVALID];
        }
        foreach ($raw->pending_entities as $entity) {
            if (!($entity instanceof \stdClass)) {
                return ["pending_entities" => [], "next_cursor" => null, "poll_after_seconds" => 3600, "error" => Engine_TransportInterface::ERROR_API_INVALID];
            }
        }
        $this->diagnostics->recordCredentialEvidence($userKey, 'verified', \gmdate('c'));
        return [
            "pending_entities" => $decoded["pending_entities"],
            "next_cursor" => isset($decoded["next_cursor"]) && \is_string($decoded["next_cursor"]) ? $decoded["next_cursor"] : null,
            "poll_after_seconds" => isset($decoded["poll_after_seconds"]) && \is_int($decoded["poll_after_seconds"]) ? $decoded["poll_after_seconds"] : 3600,
            "error" => null,
        ];
    }

    public function reconciliationScopeIsCurrent(string $expectedScope): bool {
        return $this->scopedRoute($expectedScope) !== null;
    }

       
                                                                               
      
                                                                                       
                                                                                
       
    private function scopedRoute(string $expected): ?array {
        global $wpdb;
        try {
            $endpoint = $this->configStore->getEndpoint();
            $key = $this->configStore->getUserKey();
            $blog = \function_exists('get_current_blog_id') ? \get_current_blog_id() : null;
            $table = \is_object($wpdb) && isset($wpdb->options) && \is_string($wpdb->options) ? $wpdb->options : null;
            $site = $this->currentReconciliationSiteId();
            if ($endpoint === null || $endpoint === '' || $key === null || $key === '' || $site === null || $blog === null || $table === null) {
                return null;
            }
            $binding = Indexing_InitialObservation::binding($endpoint, $key, $site);
            if ($binding === null || !\hash_equals($expected, $binding) || !$this->reconciliationOptions->matches()
                || !$this->configStore->isSemanticEnabled() || $this->currentReconciliationSiteId() !== $site
                || $this->configStore->getEndpoint() !== $endpoint || $this->configStore->getUserKey() !== $key
                || !isset($wpdb->options) || $wpdb->options !== $table || \get_current_blog_id() !== $blog) {
                return null;
            }
            return ['endpoint' => $endpoint, 'key' => $key, 'site' => $site, 'blog' => $blog, 'table' => $table];
        } catch (\Throwable $exception) {
            return null;
        }
    }

    private function validPendingCursor(string $cursor): bool {
        if (\preg_match('/\A(?:0|[1-9][0-9]*)\z/', $cursor) !== 1) {
            return false;
        }
        $maximum = '9007199254740991';
        return \strlen($cursor) < \strlen($maximum)
            || (\strlen($cursor) === \strlen($maximum) && \strcmp($cursor, $maximum) <= 0);
    }

       
                                                                     
                                                              
      
                                                                            
                                                                         
                                                                             
                                                                               
                                                                            
                                    
      
                                                                           
                                                                             
                                                                            
                                                                       
                                        
      
                                                                         
       
    public function fetchSpace(): array {
        $endpoint = $this->configStore->getEndpoint();
        if ($endpoint === null) {
            return ["model_id" => null, "version" => null, "error" => self::ERROR_CONFIG_MISSING];
        }
        $response = $this->httpClient->getJson(\rtrim($endpoint, "/") . "/v1/embeddings/space");
        if ($response->getError() !== null) {
            return ["model_id" => null, "version" => null, "error" => $response->getError()];
        }
        $status = $response->getStatus();
        if ($status < 200 || $status >= 300) {
            return ["model_id" => null, "version" => null, "error" => self::ERROR_SPACE_HTTP];
        }
        $decoded = \json_decode($response->getBody(), true);
        if (!\is_array($decoded)) {
            return ["model_id" => null, "version" => null, "error" => self::ERROR_SPACE_INVALID];
        }
        $modelId = isset($decoded["model_id"]) && \is_string($decoded["model_id"]) && $decoded["model_id"] !== "" ? $decoded["model_id"] : null;
        $version = isset($decoded["version"]) && \is_string($decoded["version"]) && $decoded["version"] !== "" ? $decoded["version"] : null;
        if ($modelId === null || $version === null) {
            return ["model_id" => null, "version" => null, "error" => self::ERROR_SPACE_INVALID];
        }
        return ["model_id" => $modelId, "version" => $version, "error" => null];
    }
}

   
                                                                  
   
final class Indexing_Factory implements Indexing_FactoryInterface {
                                                                  
    private const LIFECYCLE_TIMEOUT_SECONDS = 15;
                                          
    private const BACKGROUND_TIMEOUT_SECONDS = 30;

                                                                              
                                      
    private ?Indexing_ReportingBulkIndexerInterface $bulkIndexer = null;
    private ?Indexing_SpacePollerInterface $spacePoller = null;

    public function makeBulkIndexer(): Indexing_BulkIndexerInterface {
        return $this->reportingBulkIndexer();
    }

    public function makeInitialObservation(): Indexing_InitialObservationInterface {
        return new Indexing_InitialObservation((new Config_Factory())->makeStore());
    }

    private function reportingBulkIndexer(): Indexing_ReportingBulkIndexerInterface {
        return $this->bulkIndexer ??= $this->buildBulkIndexer();
    }

    private function buildBulkIndexer(): Indexing_ReportingBulkIndexerInterface {
        $configStore = (new Config_Factory())->makeStore();
        $diagnostics = (new Diagnostics_Factory())->makeStore();
        $processor = new Indexing_ContentProcessor();
        return new Indexing_BulkIndexer(
            $processor,
            $this->makeClient(self::BACKGROUND_TIMEOUT_SECONDS, $configStore, $diagnostics),
            $configStore,
            $diagnostics,
            new Indexing_FailureLedger($processor),
            initialObservation: new Indexing_InitialObservation($configStore)
        );
    }

    public function makeContentProcessor(): Indexing_ContentProcessorInterface {
        return new Indexing_ContentProcessor();
    }

    public function makeFieldMoveGuard(): Indexing_FieldMoveGuardInterface {
        return new Indexing_FieldMoveGuard(new Indexing_ContentProcessor(), (new Diagnostics_Factory())->makeStore());
    }

    public function makeManualControls(): Indexing_ManualControlsInterface {
        return new Indexing_ManualControls((new Config_Factory())->makeStore(), $this->reportingBulkIndexer());
    }

    public function makePostLifecycle(): Indexing_PostLifecycleInterface {
        $configStore = (new Config_Factory())->makeStore();
        $diagnostics = (new Diagnostics_Factory())->makeStore();
        $processor = new Indexing_ContentProcessor();
        return new Indexing_PostLifecycle(
            $processor,
            $this->makeClient(self::LIFECYCLE_TIMEOUT_SECONDS, $configStore, $diagnostics),
            $configStore,
            $diagnostics,
            new Indexing_FieldMoveGuard($processor, $diagnostics),
            new Indexing_FailureLedger($processor),
            new Indexing_InitialObservation($configStore)
        );
    }

    public function makeReindexPoller(): Indexing_ReindexPollerInterface {
        $configStore = (new Config_Factory())->makeStore();
        $diagnostics = (new Diagnostics_Factory())->makeStore();
        $processor = new Indexing_ContentProcessor();
        return new Indexing_ReindexPoller(
            $processor,
            $this->makeClient(self::BACKGROUND_TIMEOUT_SECONDS, $configStore, $diagnostics),
            $configStore,
            $diagnostics,
            new Indexing_FailureLedger($processor)
        );
    }

    public function makeSchedule(): Indexing_ScheduleInterface {
        return new Indexing_Schedule(
            (new Config_Factory())->makeStore(),
            $this->makeBulkIndexer(),
            $this->makeReindexPoller()
        );
    }

    public function makeDailyReconciliation(): Indexing_DailyReconciliationInterface {
        $configStore = (new Config_Factory())->makeStore();
        $diagnostics = (new Diagnostics_Factory())->makeStore();
        $processor = new Indexing_ContentProcessor();
        $client = $this->makeClient(self::BACKGROUND_TIMEOUT_SECONDS, $configStore, $diagnostics);
        $attributes = new Indexing_WooAttributes($processor);
        return new Indexing_DailyReconciliation(
            new Indexing_ReconciliationListReader(new Indexing_ProtectionListReader(), $client, $configStore),
            $client,
            $this->makeReindexPoller(),
            $this->makeSpacePoller(),
            $processor,
            new Indexing_ReconciliationSourceReader(),
            new Indexing_ReconciliationFields($processor, $attributes),
            $attributes,
            $configStore,
            $diagnostics
        );
    }

    public function makeSearchHitResolver(): Indexing_SearchHitResolverInterface {
        return new Indexing_SearchHitResolver(new Indexing_ContentProcessor());
    }

    public function makeSpacePoller(): Indexing_SpacePollerInterface {
        return $this->spacePoller ??= $this->buildSpacePoller();
    }

    private function buildSpacePoller(): Indexing_SpacePollerInterface {
        $configStore = (new Config_Factory())->makeStore();
        $diagnostics = (new Diagnostics_Factory())->makeStore();
        return new Indexing_SpacePoller(
            $this->makeClient(self::BACKGROUND_TIMEOUT_SECONDS, $configStore, $diagnostics),
            $this->makeBulkIndexer(),
            $configStore,
            $diagnostics
        );
    }

    private function makeClient(
        int $timeoutSeconds,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics
    ): Indexing_EmbeddingsClient {
        return new Indexing_EmbeddingsClient(
            $configStore,
            (new Http_Factory())->makeClient($timeoutSeconds),
            $diagnostics
        );
    }
}

   
                                                                   
  
                                                                              
                                                                           
                                                                             
                                                                            
                                                                            
                                       
   
final class Indexing_FailureLedger implements Indexing_FailureLedgerInterface {
    private const FAILURE_CONTENT = 1;
    private const FAILURE_ATTRIBUTE = 2;
    private const ORDINARY_MARK_VERSION = 1;
    public const OUTCOME_WAITING = "waiting";
    public const OUTCOME_STOPPED = "stopped";
    public const OUTCOME_MALFORMED_RESET = "malformed_reset";

    public const OPTION_LAST_ACCEPTED = "sole_engine_index_last_accepted";
    public const OPTION_INFLIGHT = "sole_engine_index_inflight";
    public const OPTION_RELEASED_AT = "sole_engine_index_released_at";

                                                                          
    public const STOPPED = 9999999999;
                                                                                  
    private const RUNGS = [600, 7200, 86400];
                                                                         
                                                               
    private const MAX_HOLD_AHEAD = 172800;
    private const STRIKES_TO_STOP = 3;
    private const SECONDS_PER_DAY = 86400;
                                                                            
                                                                        
    private const EDIT_RELEASE_AFTER = 600;
                                                                      
    private const ATTEMPT_LIVE_SECONDS = 600;
    private const MAX_ATTEMPT_NOTES = 20;
                                                               
    private const SITE_CLASS = [
        "config_missing",
        "site_purging",
        "user_key_invalid",
        "account_disabled",
        "quota_exceeded",
        "rate_limited",
        "provider_unavailable",
        "attribute_site_changed",
        "attribute_site_unavailable",
    ];

    private Indexing_ContentRecordsInterface $records;
    private \Closure $clock;

    public function __construct(Indexing_ContentRecordsInterface $records, ?\Closure $clock = null) {
        $this->records = $records;
        $this->clock = $clock ?? static fn(): int => \time();
    }

    public function isSiteClassError(string $code): bool {
        return self::isSiteErrorCode($code);
    }

    public static function isSiteErrorCode(string $code): bool {
        return \in_array($code, self::SITE_CLASS, true);
    }

    public function mustWait(int $postId, string $mark): bool {
        $now = $this->now();
        if (!$this->isWaitingValue($this->readHold($postId), $now)) {
            return false;
        }
        $record = $this->readRecord($postId);
                                                                                   
        if (!\is_array($record)) {
            return true;
        }
        if ($record["m"] === $mark || !$this->markCanProveEdit($postId, $record["v"])) {
            return true;
        }
        if ($now - $record["t"] < self::EDIT_RELEASE_AFTER) {
            return true;
        }
        $this->clearPost($postId);
        return false;
    }

    public function mustWaitForField(int $postId, string $mark, bool $attribute): bool {
        $record = $this->readRecord($postId);
        $kind = $attribute ? self::FAILURE_ATTRIBUTE : self::FAILURE_CONTENT;
                                                                           
        if (\is_array($record) && ($record["k"] & $kind) === 0) {
            return false;
        }
        if (!$this->mustWait($postId, $mark)) {
            return false;
        }
        $record = $this->readRecord($postId);
        return !\is_array($record) || ($record["k"] & $kind) !== 0;
    }

    public function releaseLegacyProductEdit(\WP_Post $saved, \WP_Post $before): ?bool {
        if ($saved->post_type !== "product" || $before->post_type !== "product" || $saved->ID !== $before->ID
            || $this->records->computeContentHash($saved) === $this->records->computeContentHash($before)) {
            return false;
        }
        $postId = $saved->ID;
        $raw = \get_post_meta($postId, Indexing_ContentProcessor::META_FAILURES, true);
        $record = $this->decodeRecord($raw);
        $hold = $this->readHold($postId);
        $now = $this->now();
        if (!\is_string($raw) || !\is_array($record) || $record["v"] !== 0 || $record["k"] !== self::FAILURE_CONTENT
            || $hold === null || !$this->isWaitingValue($hold, $now) || $now - $record["t"] < self::EDIT_RELEASE_AFTER) {
            return false;
        }
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->posts, $wpdb->postmeta)
            || !\method_exists($wpdb, "prepare") || !\method_exists($wpdb, "query")) {
            return null;
        }
                                                                            
                                                                                  
        $sql = $wpdb->prepare(
            "DELETE h, f FROM %i p
            JOIN %i h ON h.post_id = p.ID AND h.meta_key = %s
            JOIN %i f ON f.post_id = p.ID AND f.meta_key = %s
            LEFT JOIN %i hx ON hx.post_id = p.ID AND hx.meta_key = h.meta_key AND hx.meta_id <> h.meta_id
            LEFT JOIN %i fx ON fx.post_id = p.ID AND fx.meta_key = f.meta_key AND fx.meta_id <> f.meta_id
            WHERE p.ID = %d AND p.post_type = 'product' AND hx.meta_id IS NULL AND fx.meta_id IS NULL
            AND BINARY h.meta_value = BINARY %s AND BINARY f.meta_value = BINARY %s
            AND BINARY p.post_title = BINARY %s AND BINARY p.post_content = BINARY %s
            AND BINARY p.post_excerpt = BINARY %s",
            $wpdb->posts,
            $wpdb->postmeta,
            Indexing_ContentProcessor::META_HOLD,
            $wpdb->postmeta,
            Indexing_ContentProcessor::META_FAILURES,
            $wpdb->postmeta,
            $wpdb->postmeta,
            $postId,
            (string) $hold,
            $raw,
            $saved->post_title,
            $saved->post_content,
            $saved->post_excerpt
        );
        if (!\is_string($sql)) {
            return null;
        }
        $deleted = $wpdb->query($sql);
        \wp_cache_delete($postId, "post_meta");
        if ($deleted === 2) {
            \wp_cache_set_posts_last_changed();
            return true;
        }
        return $deleted === 0 ? false : null;
    }

    public function moveLegacyAttributeHistory(int $postId, string $site, Indexing_AttributeReceiptInterface $receipt): bool {
        $raw = \get_post_meta($postId, Indexing_ContentProcessor::META_FAILURES, true);
        $record = $this->decodeRecord($raw);
        if (!\is_string($raw) || !\is_array($record) || ($record["k"] & self::FAILURE_ATTRIBUTE) === 0) {
            return true;
        }
        $rawHold = \get_post_meta($postId, Indexing_ContentProcessor::META_HOLD, true);
        $hold = $this->readHold($postId);
        if (!\is_string($rawHold) || ($rawHold !== "" && $hold === null)) {
            return false;
        }
        $debt = $receipt->adoptLegacy($postId, $site, $record, $hold ?? 0);
        if ($debt === null) {
            return false;
        }
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta)
            || !\method_exists($wpdb, "prepare") || !\method_exists($wpdb, "query")) {
            return false;
        }
                                                                           
                                                                               
        $mixed = ($record["k"] & self::FAILURE_CONTENT) !== 0;
        $joins = "%i f
            JOIN %i a ON a.post_id = f.post_id AND a.meta_key = %s
            LEFT JOIN %i h ON h.post_id = f.post_id AND h.meta_key = %s
            LEFT JOIN %i fx ON fx.post_id = f.post_id AND fx.meta_key = f.meta_key AND fx.meta_id <> f.meta_id
            LEFT JOIN %i ax ON ax.post_id = a.post_id AND ax.meta_key = a.meta_key AND ax.meta_id <> a.meta_id
            LEFT JOIN %i hx ON hx.post_id = h.post_id AND hx.meta_key = h.meta_key AND hx.meta_id <> h.meta_id
            ";
        $predicate = "WHERE f.post_id = %d AND f.meta_key = %s
            AND fx.meta_id IS NULL AND ax.meta_id IS NULL AND hx.meta_id IS NULL
            AND BINARY f.meta_value = BINARY %s AND BINARY a.meta_value = BINARY %s
            AND ((%s = '' AND h.meta_id IS NULL) OR BINARY h.meta_value = BINARY %s)";
        $args = [
            $wpdb->postmeta,
            $wpdb->postmeta,
            Indexing_AttributeIndexerInterface::META_VERSION,
            $wpdb->postmeta,
            Indexing_ContentProcessor::META_HOLD,
            $wpdb->postmeta,
            $wpdb->postmeta,
            $wpdb->postmeta,
            $postId,
            Indexing_ContentProcessor::META_FAILURES,
            $raw,
            $debt,
            $rawHold,
            $rawHold,
        ];
        if ($mixed) {
            $content = \wp_json_encode([
                "a" => $record["a"], "s" => $record["s"], "t" => $record["t"], "d" => $record["d"], "m" => $record["m"],
            ]);
            if (!\is_string($content)) {
                return false;
            }
            \array_splice($args, 8, 0, [$content]);
            $sql = $wpdb->prepare("UPDATE {$joins} SET f.meta_value = %s {$predicate}", $args);
        } else {
            $sql = $wpdb->prepare("DELETE f, h FROM {$joins} {$predicate}", $args);
        }
        if (!\is_string($sql)) {
            return false;
        }
        $deleted = $wpdb->query($sql);
        \wp_cache_delete($postId, "post_meta");
        if ($deleted !== ($mixed || $rawHold === "" ? 1 : 2)) {
            return false;
        }
        \wp_cache_set_posts_last_changed();
        return true;
    }

    public function recordFailure(int $postId, string $mark, bool $attribute = false): string {
        $now = $this->now();
        $kind = $attribute ? self::FAILURE_ATTRIBUTE : self::FAILURE_CONTENT;
        $previous = $this->readRecordBesideHold($postId);
        if ($previous === false) {
                                                                          
                                                                            
            $this->writeLedger($postId, ["a" => 3, "s" => 0, "t" => $now, "d" => 0, "m" => $mark, "k" => self::FAILURE_CONTENT | $kind, "v" => 0], $this->holdAfterReset($postId, $now));
            return self::OUTCOME_MALFORMED_RESET;
        }
                                                                           
        if (\is_array($previous) && $previous["m"] !== $mark
            && $previous["k"] === $kind && $this->markCanProveEdit($postId, $previous["v"])) {
            $previous = null;
        }
        return $this->write($postId, $previous, $mark, $now, null, $kind);
    }

    public function recordInterrupted(int $postId, string $mark, int $since, bool $attribute = false): string {
        $kind = $attribute ? self::FAILURE_ATTRIBUTE : self::FAILURE_CONTENT;
        $previous = $this->readRecordBesideHold($postId);
                                                                               
                                                                         
        if (\is_array($previous) && $previous["t"] >= $since) {
            return self::OUTCOME_WAITING;
        }
        if ($previous === false) {
            $this->writeLedger($postId, ["a" => 3, "s" => 0, "t" => $since, "d" => 0, "m" => $mark, "k" => self::FAILURE_CONTENT | $kind, "v" => 0], $this->holdAfterReset($postId, $this->now()));
            return self::OUTCOME_MALFORMED_RESET;
        }
        if (\is_array($previous) && $previous["m"] !== $mark
            && $previous["k"] === $kind && $this->markCanProveEdit($postId, $previous["v"])) {
            $previous = null;
        }
        return $this->write($postId, $previous, $mark, $since, $this->now(), $kind);
    }

    public function outcomeLine(int $postId, string $outcome, string $code): ?string {
        if ($outcome === self::OUTCOME_STOPPED) {
            return "indexing: post " . $postId . " stopped after repeated failures: " . $code;
        }
        if ($outcome === self::OUTCOME_MALFORMED_RESET) {
            return "indexing: post " . $postId . " had no readable failure record beside its wait and was set to wait a day";
        }
        return null;
    }

    public function recordAccepted(): void {
        \update_option(self::OPTION_LAST_ACCEPTED, (string) $this->now(), false);
    }

    public function clearPost(int $postId): void {
                                                                            
        \delete_post_meta($postId, Indexing_ContentProcessor::META_HOLD);
        \delete_post_meta($postId, Indexing_ContentProcessor::META_FAILURES);
    }

    public function clearFieldFailure(int $postId, bool $attribute): void {
        $record = $this->readRecord($postId);
        if (!\is_array($record)) {
            return;
        }
        $kind = $attribute ? self::FAILURE_ATTRIBUTE : self::FAILURE_CONTENT;
        $remaining = $record["k"] & ~$kind;
        if ($remaining === 0) {
            $this->clearPost($postId);
            return;
        }
        $record["k"] = $remaining;
        $this->storeRecord($postId, $record);
    }

    public function beginAttempt(int $postId, string $token): void {
        $notes = $this->readAttemptNotes();
        foreach ($notes as $existing) {
            if ($existing["post"] === $postId) {
                                                                           
                                                                             
                $notes = \array_values(\array_filter($notes, static fn(array $n): bool => $n["post"] !== $postId));
                $notes[] = ["post" => $postId, "token" => $token, "since" => $existing["since"]];
                $this->writeAttemptNotes($notes);
                return;
            }
        }
        $notes[] = ["post" => $postId, "token" => $token, "since" => $this->now()];
        if (\count($notes) > self::MAX_ATTEMPT_NOTES) {
            $notes = \array_slice($notes, -self::MAX_ATTEMPT_NOTES);
        }
        $this->writeAttemptNotes($notes);
    }

    public function endAttempt(int $postId, string $token): void {
        $notes = $this->readAttemptNotes();
        $kept = \array_values(\array_filter(
            $notes,
            static fn(array $n): bool => !($n["post"] === $postId && $n["token"] === $token)
        ));
        if (\count($kept) === \count($notes)) {
            return;
        }
        if ($kept === []) {
            \delete_option(self::OPTION_INFLIGHT);
            return;
        }
        $this->writeAttemptNotes($kept);
    }

    public function liveAttemptPostIds(): array {
        $now = $this->now();
        $ids = [];
        foreach ($this->readAttemptNotes() as $note) {
            if ($note["since"] <= $now && $now - $note["since"] <= self::ATTEMPT_LIVE_SECONDS) {
                $ids[] = $note["post"];
            }
        }
        return $ids;
    }

    public function staleAttempts(): array {
        $now = $this->now();
        $stale = [];
        foreach ($this->readAttemptNotes() as $note) {
            if ($note["since"] > $now || $now - $note["since"] > self::ATTEMPT_LIVE_SECONDS) {
                $stale[] = ["post" => $note["post"], "token" => $note["token"], "since" => $note["since"], "future" => $note["since"] > $now];
            }
        }
        return $stale;
    }

    public function sqlNotWaiting(string $alias): string {
        return "NOT (" . $this->sqlWaitingOrStopped($alias) . ")";
    }

    public function sqlWaiting(string $alias): string {
        return $this->holdExists($alias, $this->heldNowCondition());
    }

    public function sqlWaitingUntil(string $alias): string {
        global $wpdb;
        $held = $this->heldNowCondition();
        return "(SELECT MIN(CAST(lh.meta_value AS UNSIGNED)) FROM {$wpdb->postmeta} lh
            WHERE lh.post_id = {$alias}.ID AND lh.meta_key = '" . Indexing_ContentProcessor::META_HOLD . "' AND {$held})";
    }

    public function sqlKnownContentFailure(string $alias): ?string {
        global $wpdb;
        if (!\is_object($wpdb) || !isset($wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return null;
        }
                                                                            
                                                                       
                                                                             
        $pattern = '^[{]"a":[0-9]+,"s":[0-9]+,"t":[0-9]+,"d":[0-9]+,"m":"[0-9a-f]{16}"(,"v":1|,"k":3)?[}]$';
        $meta = Indexing_ContentProcessor::META_FAILURES;
        $sql = $wpdb->prepare(
            "(SELECT COUNT(*) FROM {$wpdb->postmeta} lf WHERE lf.post_id = {$alias}.ID AND lf.meta_key = %s) = 1
            AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} lc WHERE lc.post_id = {$alias}.ID
                AND lc.meta_key = %s AND lc.meta_value REGEXP %s)",
            $meta, $meta, $pattern
        );
        return \is_string($sql) ? $sql : null;
    }

    public function sqlStopped(string $alias): string {
        return $this->holdExists($alias, $this->stoppedCondition());
    }

    public function sqlNotStopped(string $alias): string {
        return "NOT (" . $this->sqlStopped($alias) . ")";
    }

    public function sqlHasRecord(string $alias): string {
        return $this->recordExists($alias);
    }

    public function sqlNoRecord(string $alias): string {
        return "NOT (" . $this->recordExists($alias) . ")";
    }

    public function releaseAll(): bool {
        if (!$this->records->removeAllMetaKey(Indexing_ContentProcessor::META_HOLD)) {
            return false;
        }
        \update_option(self::OPTION_RELEASED_AT, (string) $this->now(), false);
        return true;
    }

    public function clearEverything(): bool {
                                                                           
        $holds = $this->records->removeAllMetaKey(Indexing_ContentProcessor::META_HOLD);
        $failures = $this->records->removeAllMetaKey(Indexing_ContentProcessor::META_FAILURES);
        \delete_option(self::OPTION_INFLIGHT);
        \delete_option(self::OPTION_RELEASED_AT);
        return $holds && $failures;
    }

    private function now(): int {
        return ($this->clock)();
    }

       
                                                                                             
       
    private function write(int $postId, ?array $previous, string $mark, int $now, ?int $holdFrom, int $kind): string {
        $attempts = ($previous === null ? 0 : $previous["a"]) + 1;
        $strikes = $previous === null ? 0 : $previous["s"];
        $day = $previous === null ? 0 : $previous["d"];
        $today = \intdiv($now, self::SECONDS_PER_DAY);
                                                                         
                                                                             
        $stopped = $this->readHold($postId) === self::STOPPED;
        if ($previous !== null && $this->hasContrast($previous["t"])) {
            if ($previous["s"] >= self::STRIKES_TO_STOP) {
                                                                              
                                                    
                $stopped = true;
                $day = $today;
            } elseif ($previous["d"] !== $today) {
                $strikes++;
                $day = $today;
                $stopped = $stopped || $strikes >= self::STRIKES_TO_STOP;
            }
        }
        $rung = self::RUNGS[\min($attempts, \count(self::RUNGS)) - 1];
        $combinedKind = ($previous["k"] ?? 0) | $kind;
                                                                                   
        $version = $combinedKind === self::FAILURE_CONTENT ? ($previous["v"] ?? self::ORDINARY_MARK_VERSION) : 0;
        $this->writeLedger(
            $postId,
            ["a" => $attempts, "s" => $strikes, "t" => $now, "d" => $day, "m" => $mark, "k" => $combinedKind, "v" => $version],
                                                                              
                                                                       
            $stopped ? self::STOPPED : ($holdFrom ?? $now) + $rung
        );
        return $stopped ? self::OUTCOME_STOPPED : self::OUTCOME_WAITING;
    }

                                                                               
                                                                         
                                                     
    private function hasContrast(int $previousAttempt): bool {
        $accepted = $this->readStamp(self::OPTION_LAST_ACCEPTED);
        return $accepted > $previousAttempt && $accepted > $this->readStamp(self::OPTION_RELEASED_AT);
    }

       
                                                                              
                                                   
      
                                                                                      
       
    private function writeLedger(int $postId, array $record, int $hold): void {
        $this->storeRecord($postId, $record);
        \update_post_meta($postId, Indexing_ContentProcessor::META_HOLD, (string) $hold);
    }

                                                                                          
    private function storeRecord(int $postId, array $record): void {
        $encoded = ["a" => $record["a"], "s" => $record["s"], "t" => $record["t"], "d" => $record["d"], "m" => $record["m"]];
        if ($record["k"] !== self::FAILURE_CONTENT) {
            $encoded["k"] = $record["k"];
        }
        if ($record["v"] === self::ORDINARY_MARK_VERSION) {
            $encoded["v"] = self::ORDINARY_MARK_VERSION;
        }
        \update_post_meta($postId, Indexing_ContentProcessor::META_FAILURES, (string) \wp_json_encode($encoded));
    }

    private function markCanProveEdit(int $postId, int $version): bool {
        if ($version === self::ORDINARY_MARK_VERSION) {
            return true;
        }
                                                                                  
        $post = $this->records->readFreshPost($postId);
        return $post !== null && $post->post_type !== "product";
    }

    private function readHold(int $postId): ?int {
        $value = \get_post_meta($postId, Indexing_ContentProcessor::META_HOLD, true);
        return \is_string($value) && \preg_match('/^[0-9]{1,12}$/', $value) === 1 ? (int) $value : null;
    }

                                                                             
                                                                    
    private function isWaitingValue(?int $hold, int $now): bool {
        if ($hold === null) {
            return false;
        }
        return $hold === self::STOPPED || ($hold > $now && $hold <= $now + self::MAX_HOLD_AHEAD);
    }

       
                                                                                          
                                                                    
       
    private function readRecord(int $postId): array|false|null {
        $value = \get_post_meta($postId, Indexing_ContentProcessor::META_FAILURES, true);
        return $this->decodeRecord($value);
    }

                                                                                              
    private function decodeRecord(mixed $value): array|false|null {
        if ($value === "" || $value === null) {
            return null;
        }
        $decoded = \is_string($value) ? \json_decode($value, true) : null;
        if (!\is_array($decoded)) {
            return false;
        }
        foreach (["a", "s", "t", "d"] as $key) {
            if (!isset($decoded[$key]) || !\is_int($decoded[$key]) || $decoded[$key] < 0) {
                return false;
            }
        }
        if (!isset($decoded["m"]) || !\is_string($decoded["m"]) || \preg_match('/^[0-9a-f]{16}$/', $decoded["m"]) !== 1) {
            return false;
        }
        $kind = $decoded["k"] ?? self::FAILURE_CONTENT;
        if (!\is_int($kind) || $kind < 1 || $kind > 3) {
            return false;
        }
        $version = $decoded["v"] ?? 0;
        if ($version !== 0 && ($version !== self::ORDINARY_MARK_VERSION || $kind !== self::FAILURE_CONTENT)) {
            return false;
        }
        return ["a" => $decoded["a"], "s" => $decoded["s"], "t" => $decoded["t"], "d" => $decoded["d"], "m" => $decoded["m"], "k" => $kind, "v" => $version];
    }

                                                                                      
    private function holdAfterReset(int $postId, int $now): int {
        return $this->readHold($postId) === self::STOPPED ? self::STOPPED : $now + self::RUNGS[2];
    }

                                                                             
                                                                      
    private function readRecordBesideHold(int $postId): array|false|null {
        $record = $this->readRecord($postId);
        return $record === null && $this->readHold($postId) !== null ? false : $record;
    }

    private function readStamp(string $option): int {
        $value = \get_option($option);
        return \is_string($value) && \ctype_digit($value) ? (int) $value : 0;
    }

       
                                                                      
       
    private function readAttemptNotes(): array {
        $value = \get_option(self::OPTION_INFLIGHT);
        if (!\is_string($value) || $value === "") {
            return [];
        }
        $notes = [];
        foreach (\explode(" ", $value) as $item) {
            $parts = \explode(":", $item);
            if (\count($parts) === 3 && \ctype_digit($parts[0]) && \ctype_digit($parts[2]) && \preg_match('/^[0-9a-f]{8}$/', $parts[1]) === 1) {
                $notes[] = ["post" => (int) $parts[0], "token" => $parts[1], "since" => (int) $parts[2]];
            }
        }
        return $notes;
    }

       
                                                                            
       
    private function writeAttemptNotes(array $notes): void {
        $items = \array_map(static fn(array $n): string => $n["post"] . ":" . $n["token"] . ":" . $n["since"], $notes);
        \update_option(self::OPTION_INFLIGHT, \implode(" ", $items), false);
    }

    private function heldNowCondition(): string {
        $now = $this->now();
        $value = "CAST(lh.meta_value AS UNSIGNED)";
        return "({$value} > {$now} AND {$value} <= " . ($now + self::MAX_HOLD_AHEAD) . ")";
    }

    private function stoppedCondition(): string {
        return "lh.meta_value = '" . self::STOPPED . "'";
    }

    private function sqlWaitingOrStopped(string $alias): string {
        return $this->holdExists($alias, "(" . $this->heldNowCondition() . " OR " . $this->stoppedCondition() . ")");
    }

    private function holdExists(string $alias, string $condition): string {
        global $wpdb;
        return "EXISTS (SELECT 1 FROM {$wpdb->postmeta} lh WHERE lh.post_id = {$alias}.ID AND lh.meta_key = '"
            . Indexing_ContentProcessor::META_HOLD . "' AND {$condition})";
    }

    private function recordExists(string $alias): string {
        global $wpdb;
        return "EXISTS (SELECT 1 FROM {$wpdb->postmeta} lr WHERE lr.post_id = {$alias}.ID AND lr.meta_key = '"
            . Indexing_ContentProcessor::META_FAILURES . "')";
    }
}

   
                                                                             
                                                                              
                                                           
   
final class Indexing_FieldMoveGuard implements Indexing_FieldMoveReceiptsInterface {
    private const ERROR_NOT_INVALIDATED = "receipt_invalidation_failed";

    private Indexing_ContentRecordsInterface $processor;
    private Diagnostics_StoreInterface $diagnostics;

    public function __construct(Indexing_ContentRecordsInterface $processor, Diagnostics_StoreInterface $diagnostics) {
        $this->processor = $processor;
        $this->diagnostics = $diagnostics;
    }

    public function onPostSavedWhileDisabled(int $postId, ?\WP_Post $postBefore): void {
        $post = $this->processor->readFreshPost($postId);
        if ($post === null || !$this->processor->isPublicPostType($post->post_type)) {
            return;
        }
        if ($this->invalidateIfMoved($post, $postBefore) !== null) {
            $this->report($post->ID);
        }
    }

    public function invalidateIfMoved(\WP_Post $saved, ?\WP_Post $before): ?string {
        if ($before === null) {
            return null;
        }
        $receipt = $this->processor->computeLegacyHash($saved);
        if (
            $this->processor->getStoredHash($saved->ID) !== $receipt
            || $this->processor->computeContentHash($before) === $this->processor->computeContentHash($saved)
        ) {
            return null;
        }
        return $this->removeReceipt($saved->ID, $receipt) ? null : $receipt;
    }

    public function reportIfStanding(int $postId, string $receipt): void {
        if ($this->processor->getStoredHash($postId) === $receipt) {
            $this->report($postId);
        }
    }

    private function report(int $postId): void {
        $this->diagnostics->recordError(
            self::ERROR_NOT_INVALIDATED,
            "indexing: post " . $postId . ": text moved between fields and the old indexed record could not be removed. Press Reindex everything (it needs semantic features on).",
            \gmdate("c")
        );
    }

                                                                                
                                                                                
                                                                               
                                                                             
                                               
    private function removeReceipt(int $postId, string $receipt): bool {
        Indexing_BulkIndexer::requestDrain();
        if (!Indexing_BulkIndexer::drainIsOwed()) {
            return false;
        }
        if (!$this->processor->clearWithdrawal($postId)) {
            return false;
        }
        return $this->processor->removeHashIfStill($postId, $receipt);
    }
}

                                                                                                                                                                                                                                   
final class Indexing_InitialObservation implements Indexing_InitialObservationInterface {
    private const OPTION = "sole_engine_initial_product_drain";
    private const FRESH = "fresh";
    private const INVALID = "invalid";
    private const KEY = "sole_engine_user_key";
    private const ENABLED = "sole_engine_semantic_enabled";
    private const WATCHED = [self::KEY, self::ENABLED, "sole_engine_endpoint", "sole_engine_debug_mode", "home"];
    private const TERMINAL = ["completed", "partial", "failed", "empty"];
    private const STATES = ["queued", "progressing", "waiting", "stalled", "stopped", "unknown", ...self::TERMINAL];
    private const STALE_AFTER = 300;
    private const ABANDONED_AFTER = 600;

    private ?string $preparingOption = null;
    private bool $setupReachedAdd = false;
                                        
    private array $edits = [];

    public function __construct(private readonly Config_StoreInterface $config) {}

    public function activate(bool $networkWide): void {
        if (!$networkWide && !\is_multisite() && \get_option("sole_engine_drain_migration") === false
            && \get_option("sole_engine_bulk_index_needed") === false
            && $this->config->getUserKey() === null) {
            \add_option(self::OPTION, self::FRESH, "", false);
        }
    }

    public function register(): void {
        foreach (self::WATCHED as $name) {
            \add_filter("pre_update_option_" . $name, function (mixed $value, mixed $old) use ($name): mixed {
                if ($value !== $old) {
                    $this->beforeSetting($name, $value, false);
                }
                return $value;
            }, PHP_INT_MAX, 2);
        }
        \add_action("add_option", function (string $name, mixed $value): void {
            if (\in_array($name, self::WATCHED, true)) {
                $this->beforeSetting($name, $value, true);
            }
        }, 10, 2);
        \add_action("delete_option", function (string $name): void {
            if (\in_array($name, self::WATCHED, true)) {
                $this->invalidate();
            }
        }, 10, 1);
        \add_action("added_option", $this->confirmSetting(...), 10, 1);
        \add_action("updated_option", $this->confirmSetting(...), 10, 1);
        \add_filter("wp_insert_post_data", function (array $data, array $post, mixed $raw, bool $update): array {
            $rawId = $post["ID"] ?? null;
            $id = \is_int($rawId) ? $rawId : $this->unsigned($rawId);
            if ($update && $id !== null && $id > 0 && ($data["post_type"] ?? null) === "product") {
                $lease = $this->begin($id, false);
                if ($lease !== null) {
                    $this->edits[$id][] = $lease;
                }
            }
            return $data;
        }, PHP_INT_MAX, 4);
        \add_action("wp_after_insert_post", function (int $id): void {
            if (isset($this->edits[$id])) {
                $lease = \array_pop($this->edits[$id]);
                if ($this->edits[$id] === []) {
                    unset($this->edits[$id]);
                }
                $this->settle($lease, null);
            }
        }, PHP_INT_MAX, 1);
    }

    private function beforeSetting(string $name, mixed $value, bool $adding): void {
        $raw = $this->read();
        $row = $this->decode($raw);
        $next = $this->scope($name, $value);
        if ($row !== null) {
                                                                                 
            $sameSaveAdd = $adding && $this->preparingOption === $name && !$this->setupReachedAdd;
            if ($sameSaveAdd) {
                $this->setupReachedAdd = true;
            }
            if ($row["finish"] === null && ($next !== $row["scope"]
                || !\in_array($name, [self::KEY, self::ENABLED], true)
                || (!$row["confirmed"] && !$sameSaveAdd))) {
                $this->invalidate();
            }
            return;
        }
        if ($raw !== self::FRESH || $next === null || $this->scope() !== null
            || !\in_array($name, [self::KEY, self::ENABLED], true)) {
            return;
        }
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return;
        }
        $ceiling = $this->unsigned($wpdb->get_var("SELECT COALESCE(MAX(ID), 0) FROM {$wpdb->posts}"));
        if ($ceiling === null) {
            $this->replace($raw, self::INVALID);
            return;
        }
        if ($this->save($raw, [
            "scope" => $next, "ceiling" => $ceiling, "start" => \time(), "finish" => null,
            "state" => "queued", "progress" => 0, "open" => 0, "opened" => 0, "accepted" => false,
            "uncertain" => false, "retry" => 0, "version" => 0, "confirmed" => false, "blocked" => false,
        ])) {
            $this->preparingOption = $name;
            $this->setupReachedAdd = $adding;
        }
    }

    private function confirmSetting(string $name): void {
        if ($this->preparingOption !== $name) {
            return;
        }
        $this->preparingOption = null;
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $raw = $this->read();
            $row = $this->matching($raw);
            if ($row === null || $row["confirmed"]) {
                return;
            }
            $row["confirmed"] = true;
            if ($this->save($raw, $row)) {
                return;
            }
        }
    }

    public function status(): Indexing_InitialStatusInterface {
        $row = $this->matching($this->read());
        if ($row === null || !$row["confirmed"] || !$this->wooAvailable()
            || ($row["open"] > 0 && \time() - $row["opened"] >= self::ABANDONED_AFTER)) {
            return new Indexing_InitialStatus("unknown", null, null);
        }
        $state = $row["state"];
        if ($state === "queued" && !Indexing_BulkIndexer::drainIsOwed()
            && !\wp_next_scheduled(Indexing_BulkIndexerInterface::CRON_HOOK)) {
            $state = "unknown";
        }
        if ($state === "waiting" && $row["retry"] <= \time()) {
            $state = "progressing";
        }
        if (\in_array($state, ["queued", "progressing"], true)
            && \time() - \max($row["start"], $row["progress"], $row["retry"]) >= self::STALE_AFTER) {
            $state = "stalled";
        }
        return $state === "unknown"
            ? new Indexing_InitialStatus("unknown", null, null)
            : new Indexing_InitialStatus($state, $row["start"], $row["finish"]);
    }

                                                                           
                                                                              
    public function begin(int $postId, bool $upload = true): ?string {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $raw = $this->read();
            $row = $this->matching($raw);
            if ($row === null || $row["finish"] !== null || $postId > $row["ceiling"]) {
                return null;
            }
            if ($row["open"] === 0) {
                $row["opened"] = \time();
            }
            $row["open"]++;
            if ($upload && !$row["blocked"]) {
                $row["progress"] = \max($row["start"], \time());
                $row["state"] = "progressing";
                $row["retry"] = 0;
            }
            if ($this->save($raw, $row)) {
                return $row["scope"];
            }
        }
        $this->invalidate();
        return null;
    }

    public function confirmReceipt(?string $lease, int $postId, string $version): bool {
        global $wpdb;
        if ($lease === null || !Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta) || !\method_exists($wpdb, "prepare")) {
            return false;
        }
                                                                         
                                                                
        $sql = $wpdb->prepare(
            "SELECT IF(COUNT(*) = 1 AND MAX(BINARY meta_value = BINARY %s) = 1, 'yes', 'no')
            FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s",
            $version, $postId, Indexing_ContentProcessor::META_INDEXED_HASH
        );
        return \is_string($sql) && $wpdb->get_var($sql) === "yes";
    }

                                                                                                                                                   
    public function settle(?string $lease, ?array $result, bool $receiptConfirmed = false): void {
        if ($lease === null) {
            return;
        }
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $raw = $this->read();
            $row = $this->matching($raw);
            if ($row === null || $row["scope"] !== $lease || $row["finish"] !== null || $row["open"] < 1) {
                return;
            }
            $row["open"]--;
            if ($row["open"] === 0) {
                $row["opened"] = 0;
            }
            if ($result !== null) {
                $matched = ($result["scope_matched"] ?? false) === true;
                $error = $result["error"];
                if ($result["accepted_chunks"] > 0) {
                    if (!$matched || ($error === null && !$receiptConfirmed)) {
                        $this->invalidate();
                        return;
                    }
                    $row["accepted"] = $row["accepted"] || $error === null;
                    $row["blocked"] = false;
                    $row["progress"] = \max($row["start"], \time());
                    $row["state"] = "progressing";
                    $row["retry"] = 0;
                }
                $row["uncertain"] = $row["uncertain"] || !$matched
                    || !\in_array($error, [null, "invalid_payload", "site_purging"], true);
            }
            if ($this->save($raw, $row)) {
                return;
            }
        }
    }

    public function invalidate(): void {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $raw = $this->read();
            $row = $this->decode($raw);
            if ($row === null || $row["finish"] !== null || $this->replace($raw, self::INVALID)) {
                return;
            }
        }
    }

    public function observe(Indexing_FailureLedgerInterface $ledger, bool $blocked): void {
        $raw = $this->read();
        $row = $this->matching($raw);
        if ($row === null || !$row["confirmed"] || $row["finish"] !== null || $row["open"] > 0 || !$this->wooAvailable()) {
            return;
        }
        $cut = $this->cut($row["ceiling"], $ledger);
        if ($cut === null) {
            $row["state"] = "unknown";
            $this->save($raw, $row);
            return;
        }
        $row["blocked"] = $row["blocked"] || $blocked;
        $state = match (true) {
            $cut["total"] === 0 => "empty",
            $cut["due"] + $cut["waiting"] > 0 && $row["blocked"] => "stopped",
            $cut["due"] > 0 => $row["progress"] === 0 ? "queued" : "progressing",
            $cut["waiting"] > 0 => "waiting",
            $cut["stopped"] > 0 && $row["accepted"] => "partial",
            $cut["stopped"] === $cut["total"] && !$row["accepted"] && !$row["uncertain"] => "failed",
            $cut["stopped"] > 0 => "stopped",
            $row["accepted"] => "completed",
            default => "unknown",
        };
        $row["state"] = $state;
        $row["retry"] = $state === "waiting" ? $cut["retry"] : 0;
        if (\in_array($state, self::TERMINAL, true)) {
            $row["finish"] = \max($row["start"], \time());
        }
        $this->save($raw, $row);
    }

                                                                                                   
    private function cut(int $ceiling, Indexing_FailureLedgerInterface $ledger): ?array {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb)) {
            return null;
        }
        $settled = "EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id = p.ID
            AND pm.meta_key = %s AND pm.meta_value REGEXP '^[0-9a-f]{64}$')";
        $knownContent = $ledger->sqlKnownContentFailure("p");
        if ($knownContent === null) {
            return null;
        }
        $held = $ledger->sqlWaiting("p");
        $retry = $ledger->sqlWaitingUntil("p");
        $stopped = $ledger->sqlStopped("p");
        $public = Indexing_ContentProcessor::unprotectedSql("p");
                                                                            
                                                                                    
        $sql = $wpdb->prepare(
            "SELECT CONCAT_WS(',', COUNT(*), COALESCE(SUM(kind = 'due'),0),
                COALESCE(SUM(kind = 'waiting'),0), COALESCE(SUM(kind = 'stopped'),0),
                COALESCE(SUM(kind = 'settled'),0), COALESCE(MIN(IF(kind = 'waiting', retry, NULL)),0)) FROM (
                SELECT CASE WHEN {$settled} THEN 'settled' WHEN ({$knownContent}) AND {$stopped} THEN 'stopped'
                    WHEN ({$knownContent}) AND {$held} THEN 'waiting' ELSE 'due' END AS kind, {$retry} AS retry
                FROM {$wpdb->posts} p WHERE p.ID <= %d AND p.post_type = 'product'
                    AND p.post_status = 'publish' AND {$public}
            ) first_products",
            Indexing_ContentProcessor::META_INDEXED_HASH,
            $ceiling
        );
        $value = \is_string($sql) ? $wpdb->get_var($sql) : null;
        if (!\is_string($value)) {
            return null;
        }
        $parts = \explode(",", $value);
        if (\count($parts) !== 6) {
            return null;
        }
        [$total, $due, $waiting, $stopped, $settled, $retry] = \array_map($this->unsigned(...), $parts);
        if ($total === null || $due === null || $waiting === null || $stopped === null || $settled === null
            || $retry === null || ($waiting > 0 && $retry === 0)
            || $total !== $due + $waiting + $stopped + $settled) {
            return null;
        }
        return ["total" => $total, "due" => $due, "waiting" => $waiting, "stopped" => $stopped, "settled" => $settled, "retry" => $retry];
    }

    private function wooAvailable(): bool {
        if (!\function_exists("wc_get_product")) {
            return false;
        }
        return \in_array("product", (new Indexing_ContentProcessor())->publicPostTypes(), true);
    }

    private function scope(?string $option = null, mixed $candidate = null): ?string {
        $key = $option === self::KEY ? (\is_string($candidate) ? \trim($candidate) : null) : $this->config->getUserKey();
        $enabled = $option === self::ENABLED
            ? ($candidate === "" || $candidate === null || $candidate === false
                || (\is_string($candidate) ? \trim($candidate) === "1" : (bool) $candidate))
            : $this->config->isSemanticEnabled();
        $endpoint = $this->config->getEndpoint();
        if (!$enabled || $key === null || $key === "" || $endpoint === null || !\function_exists("get_current_blog_id")) {
            return null;
        }
        $site = (new Engine_SiteIdResolver())->resolve(\home_url());
        return self::binding($endpoint, $key, $site);
    }

    public static function binding(string $endpoint, string $key, string $site): ?string {
                                                                            
                                                                               
        return $site === "" || !\function_exists("get_current_blog_id")
            ? null
            : \hash_hmac("sha256", \implode("\0", [self::OPTION, (string) \get_current_blog_id(), $site, $endpoint]), $key);
    }

    private function read(): ?string {
                                                                        
                                                                             
        if (\get_option(self::OPTION) === false) {
            return null;
        }
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->options) || !\method_exists($wpdb, "prepare")) {
            return null;
        }
        $sql = $wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", self::OPTION);
        $value = \is_string($sql) ? $wpdb->get_var($sql) : null;
        return \is_string($value) ? $value : null;
    }

    private function replace(?string $old, string $next): bool {
        global $wpdb;
        if ($old === null || !Indexing_Wpdb::isAskable($wpdb) || !\is_object($wpdb)
            || !isset($wpdb->options) || !\method_exists($wpdb, "query") || !\method_exists($wpdb, "prepare")) {
            return false;
        }
        $sql = $wpdb->prepare(
            "UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND BINARY option_value = BINARY %s",
            $next, self::OPTION, $old
        );
        if (!\is_string($sql) || $wpdb->query($sql) !== 1) {
            return false;
        }
        \wp_cache_delete(self::OPTION, "options");
        return true;
    }

                                     
    private function save(?string $old, array $row): bool {
        if ($old === \wp_json_encode($row)) {
            return true;
        }
                                                                          
                                                                         
        $row["version"]++;
        $next = \wp_json_encode($row);
        return \is_string($next) && $this->replace($old, $next);
    }

    private function unsigned(mixed $value): ?int {
        if (!\is_string($value) || !\ctype_digit($value) || (string) (int) $value !== $value) {
            return null;
        }
        return (int) $value;
    }

                                      
    private function decode(?string $raw): ?array {
        if ($raw === null) {
            return null;
        }
        $row = \json_decode($raw, true);
        if (!\is_array($row) || \count($row) !== 14 || !\is_string($row["scope"] ?? null)
            || !\is_int($row["ceiling"] ?? null) || $row["ceiling"] < 0
            || !\is_int($row["start"] ?? null) || $row["start"] < 1 || $row["start"] > \time()
            || !\array_key_exists("finish", $row)
            || !\is_string($row["state"] ?? null) || !\in_array($row["state"], self::STATES, true)
            || !\is_int($row["progress"] ?? null) || $row["progress"] < 0
            || !\is_int($row["open"] ?? null) || $row["open"] < 0
            || !\is_int($row["opened"] ?? null) || ($row["open"] === 0 ? $row["opened"] !== 0 : $row["opened"] < 1)
            || !\is_bool($row["confirmed"] ?? null) || !\is_bool($row["blocked"] ?? null)
            || !\is_bool($row["accepted"] ?? null) || !\is_bool($row["uncertain"] ?? null)
            || !\is_int($row["retry"] ?? null) || $row["retry"] < 0
            || !\is_int($row["version"] ?? null) || $row["version"] < 1 || $row["version"] >= PHP_INT_MAX) {
            return null;
        }
        if (\in_array($row["state"], self::TERMINAL, true)
            ? (!$row["confirmed"] || !\is_int($row["finish"]) || $row["finish"] < $row["start"]
                || $row["finish"] > \time() || $row["open"] !== 0)
            : $row["finish"] !== null) {
            return null;
        }
        if ((\in_array($row["state"], ["completed", "partial"], true) && !$row["accepted"])
            || ($row["state"] === "failed" && ($row["accepted"] || $row["uncertain"]))) {
            return null;
        }
        return $row;
    }

                                      
    private function matching(?string $raw): ?array {
        $row = $this->decode($raw);
        return $row !== null && $row["scope"] === $this->scope() ? $row : null;
    }
}

final class Indexing_InitialStatus implements Indexing_InitialStatusInterface {
    public function __construct(
        private readonly string $state,
        private readonly ?int $start,
        private readonly ?int $finish
    ) {}

    public function getState(): string {
        return $this->state;
    }

    public function getStartedAt(): ?int {
        return $this->start;
    }

    public function getFinishedAt(): ?int {
        return $this->finish;
    }
}

   
                                                                         
   
final class Indexing_ManualControls implements Indexing_ManualControlsInterface {
    private const OFF = "Semantic features are off, so nothing ran. To use this button, turn them on under Advanced settings and save.";
                                                                     
    private const UNUSABLE = "no Engine user key is saved, or the custom endpoint is not valid. Correct the settings and save.";
    private const CLEAR_FAILED = "The record of what was indexed could not be confirmed cleared. Try Reindex everything again.";
    private const RETRY_FAILED = "The waits could not be cleared. Try again.";
    private const PAUSED = " | Paused: the Engine is purging this site. Try again once the purge ends.";
    private const JOB_SET = " The scheduled job is set.";
    private const JOB_NOT_SET = " The scheduled job is not set: use Run scheduled job now.";

    private Config_StoreInterface $configStore;
    private Indexing_ReportingBulkIndexerInterface $bulkIndexer;

    public function __construct(Config_StoreInterface $configStore, Indexing_ReportingBulkIndexerInterface $bulkIndexer) {
        $this->configStore = $configStore;
        $this->bulkIndexer = $bulkIndexer;
    }

    public function refuseWhileDisabled(): Indexing_ControlReplyInterface {
        return new Indexing_ControlReply(false, ["error" => "config_missing", "message" => self::OFF]);
    }

    public function runBatch(): Indexing_ControlReplyInterface {
                                                                       
                                                                           
                                                                       
                                                                              
                                                                         
                                                                       
                                                                         
                                                                        
          
                                                                           
                                                                            
                                                                              
                                                                                
                                   
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            return new Indexing_ControlReply(false, [
                "error" => "config_missing",
                                                                                
                "pending" => self::pendingForDisplay($this->bulkIndexer->countPendingPosts()),
                "message" => "Nothing ran: " . self::UNUSABLE,
            ]);
        }
        $report = $this->bulkIndexer->runReportedBatch();
        $pending = self::pendingForDisplay($this->bulkIndexer->countPendingPosts());
        $withdrawals = self::pendingForDisplay($this->bulkIndexer->countOwedWithdrawals());
        $lastError = $report->lastErrorCode();
        return new Indexing_ControlReply(true, [
            "processed" => $report->processed(),
            "failed" => $report->failed(),
            "paused" => $report->isPausedByPurge(),
            "last_error" => $lastError,
            "pending" => $pending,
            "withdrawals_pending" => $withdrawals,
            "waiting" => self::pendingForDisplay($this->bulkIndexer->countWaitingPosts()),
            "stopped" => self::pendingForDisplay($this->bulkIndexer->countStoppedPosts()),
            "message" => "Processed: " . $report->processed()
                . " | Failed: " . $report->failed()
                . ($lastError === null ? "" : " (last error: " . $lastError . ")")
                . " | " . self::queuesForDisplay($pending, $withdrawals)
                . ($report->isPausedByPurge() ? self::PAUSED : ""),
        ]);
    }

    public function readStatus(): Indexing_ControlReplyInterface {
        return new Indexing_ControlReply(true, [
            "pending" => self::pendingForDisplay($this->bulkIndexer->countPendingPosts()),
            "withdrawals_pending" => self::pendingForDisplay($this->bulkIndexer->countOwedWithdrawals()),
            "waiting" => self::pendingForDisplay($this->bulkIndexer->countWaitingPosts()),
            "stopped" => self::pendingForDisplay($this->bulkIndexer->countStoppedPosts()),
            "last_batch_run" => $this->bulkIndexer->getLastBatchRun(),
            "cron_stale" => $this->bulkIndexer->isCronStale(),
            "message" => "Status refreshed.",
        ]);
    }

    public function reindexEverything(): Indexing_ControlReplyInterface {
                                                                           
          
                                                                            
                                                                        
                                                                          
                                                
                                                                             
                                                                                  
                                                                                   
                     
                                                                       
                         
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            return new Indexing_ControlReply(false, [
                "error" => "reindex_refused",
                "message" => "Nothing was cleared: " . self::UNUSABLE,
            ]);
        }
        $pending = $this->bulkIndexer->reindexAll();
                                                                               
                                                                               
                                                                              
                      
        if (!$this->bulkIndexer->didLastReindexClear()) {
            return new Indexing_ControlReply(false, [
                "error" => "reindex_clear_failed",
                "message" => self::CLEAR_FAILED,
            ]);
        }
        return $this->clearedReply($pending, $this->bulkIndexer->countOwedWithdrawals());
    }

    public function retryStopped(): Indexing_ControlReplyInterface {
                                                                          
                                                                           
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            return new Indexing_ControlReply(false, [
                "error" => "retry_refused",
                "message" => "Nothing was sent again: " . self::UNUSABLE,
            ]);
        }
        if (!$this->bulkIndexer->retryStopped()) {
            return new Indexing_ControlReply(false, [
                "error" => "retry_failed",
                "message" => self::RETRY_FAILED,
            ]);
        }
        $pending = self::pendingForDisplay($this->bulkIndexer->countPendingPosts());
        $withdrawals = self::pendingForDisplay($this->bulkIndexer->countOwedWithdrawals());
        return new Indexing_ControlReply(true, [
            "pending" => $pending,
            "withdrawals_pending" => $withdrawals,
            "waiting" => self::pendingForDisplay($this->bulkIndexer->countWaitingPosts()),
            "stopped" => self::pendingForDisplay($this->bulkIndexer->countStoppedPosts()),
            "scheduled" => $this->bulkIndexer->isBulkScheduled(),
            "message" => "The waits were cleared: those posts are queued to be sent again. "
                . self::queuesForDisplay($pending, $withdrawals) . "."
                . ($this->bulkIndexer->isBulkScheduled() ? self::JOB_SET : self::JOB_NOT_SET),
        ]);
    }

                                                                           
                                                                              
                                  
    private function clearedReply(?int $pending, ?int $withdrawals): Indexing_ControlReplyInterface {
        $scheduled = $this->bulkIndexer->isBulkScheduled();
        $message = "The record of what was indexed was cleared. "
            . self::queuesForDisplay(self::pendingForDisplay($pending), self::pendingForDisplay($withdrawals)) . ".";
        if ($scheduled) {
            $message .= self::JOB_SET;
        } elseif ($pending !== 0 || $withdrawals !== 0) {
            $message .= self::JOB_NOT_SET;
        }
        return new Indexing_ControlReply(true, [
            "pending" => self::pendingForDisplay($pending),
            "withdrawals_pending" => self::pendingForDisplay($withdrawals),
            "waiting" => self::pendingForDisplay($this->bulkIndexer->countWaitingPosts()),
            "stopped" => self::pendingForDisplay($this->bulkIndexer->countStoppedPosts()),
            "counts_read" => $pending !== null && $withdrawals !== null,
            "scheduled" => $scheduled,
            "message" => $message,
        ]);
    }

    private static function queuesForDisplay(string $pending, string $withdrawals): string {
        return "Posts pending: " . $pending . " | Protected-post deletes pending: " . $withdrawals;
    }

       
                                                            
      
                                                                       
                                                                       
                                                                               
                                                                              
                                                                               
                                                     
      
                                                                               
                                                
       
    private static function pendingForDisplay(?int $count): string {
        return $count === null ? "unknown" : (string) $count;
    }
}

   
                                                                          
   
final class Indexing_PostLifecycle implements Indexing_PostLifecycleInterface {
    private Indexing_ContentRecordsInterface $processor;
    private Indexing_EmbeddingsClientInterface $client;
    private Config_StoreInterface $configStore;
    private Diagnostics_StoreInterface $diagnostics;
    private Indexing_FieldMoveReceiptsInterface $fieldMoves;
    private Indexing_FailureLedgerInterface $ledger;
                                                                                  
    private array $failedDeletes = [];

    public function onSemanticEnabled(): void {
        Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
    }

    public function onWooTaxonomyChanged(): void {
        Indexing_BulkIndexer::requestAttributeScan($this->configStore, $this->client->currentSiteId());
    }

    public function onWooProductSaved(int $postId): void {
        $post = $this->processor->readFreshPost($postId);
        if ($post === null || $post->post_type !== "product" || $post->post_status !== "publish") {
            return;
        }
        $receipt = new Indexing_AttributeReceipt();
        $rows = $receipt->rows($postId);
        $source = new Indexing_WooAttributes($this->processor);
        $text = $source->snapshot($postId);
        $site = $this->client->currentSiteId();
        if ($rows !== null && \count($rows) === 1 && $text !== null && $site !== ""
            && $rows[0]["value"] === $receipt->acceptedValue($site, $source->version($text))) {
            return;
        }
                                                                          
                                                                   
        $cleared = $rows !== null;
        if ($rows === []) {
            $cleared = $receipt->ensureOwed($postId);
        } elseif ($rows !== null) {
            foreach ($rows as $row) {
                $updated = $text === null || $site === ""
                    ? $receipt->invalidateObserved($postId, $row)
                    : $receipt->reconcileSource($postId, $row, $site, $source->version($text));
                $cleared = $cleared && $updated;
            }
        }
        if (!$cleared) {
                                                                              
                                                                          
            $this->onWooTaxonomyChanged();
        }
        Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
        if (!$cleared) {
            $this->recordError("attribute_receipt_remove_failed", "indexing: product " . $postId . " attribute receipt could not be invalidated");
        }
    }

    private function attributeWorkOwed(\WP_Post $post): bool {
        if ($post->post_type !== "product" || !\function_exists("wc_get_product")) {
            return false;
        }
        $receipt = new Indexing_AttributeReceipt();
        $rows = $receipt->rows($post->ID);
        return $rows === null || !$receipt->currentForSite($rows, $this->client->currentSiteId());
    }

    public function __construct(
        Indexing_ContentRecordsInterface $processor,
        Indexing_EmbeddingsClientInterface $client,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics,
        Indexing_FieldMoveReceiptsInterface $fieldMoves,
        ?Indexing_FailureLedgerInterface $ledger = null,
        private readonly ?Indexing_InitialObservation $initialObservation = null
    ) {
        $this->processor = $processor;
        $this->client = $client;
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
        $this->fieldMoves = $fieldMoves;
        $this->ledger = $ledger ?? new Indexing_FailureLedger($processor);
    }

    public function onPostSaved(int $postId, \WP_Post $post, bool $update, ?\WP_Post $postBefore = null): void {
        if (!$this->configStore->isSemanticEnabled()) {
                                                                              
                                                                           
            $this->fieldMoves->onPostSavedWhileDisabled($postId, $postBefore);
            return;
        }
        if (!$this->processor->isPublicPostType($post->post_type)) {
            return;
        }
        $saved = $post;
                                                                            
                                                                
        $post = $this->processor->readFreshPost($postId);
        if ($post === null) {
            return;
        }
        if ($post->post_type === "product" && $this->processor->isIndexable($post)) {
            if (!$this->ledger->moveLegacyAttributeHistory($postId, $this->client->currentSiteId(), new Indexing_AttributeReceipt())) {
                $this->recordError("attribute_history_migration_failed", "indexing: product " . $postId . " legacy attribute history could not be transferred");
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
                return;
            }
            if ($postBefore !== null && $this->processor->computeContentHash($saved) === $this->processor->computeContentHash($post)
                && $this->ledger->releaseLegacyProductEdit($saved, $postBefore) === null) {
                $this->recordError("failure_hold_release_failed", "indexing: product " . $postId . " legacy content hold could not be released");
            }
        }
                                                                        
                                                                  
        $standing = $this->fieldMoves->invalidateIfMoved($post, $postBefore);
                                                                             
                                            
        $this->withdrawOrIndex($postId, $post, $standing !== null);
                                                                                
                          
        if ($standing !== null) {
            $this->fieldMoves->reportIfStanding($postId, $standing);
        }
    }

    private function withdrawOrIndex(int $postId, \WP_Post $post, bool $receiptDisproved): void {
                                                                          
                                                                     
        if ($this->processor->isProtected($post)) {
            $this->withdrawIfOwed($postId);
            return;
        }
        if (!$this->processor->isIndexable($post) || (!$receiptDisproved && !$this->processor->needsIndexing($post))) {
            return;
        }
        $hash = $this->processor->computeContentHash($post);
        $chunks = $this->processor->buildChunkPayload($post, $hash);
        if (\count($chunks) === 0) {
                                                                               
                                                          
              
                                                                             
                                                                                     
                                                                              
                                                                              
                                                                         
                                                                            
                                                  
              
                                                                              
                                                                               
                                                                               
                        
            $attributeOwed = $this->attributeWorkOwed($post);
            $this->processor->storeHash($postId, $hash, $attributeOwed);
            if ($attributeOwed) {
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
            }
            return;
        }
                                                                               
                                                                             
                                                                              
                                                                             
        $mark = \substr($hash, 0, 16);
        if ($post->post_type === "product" && \function_exists("wc_get_product")
            ? $this->ledger->mustWaitForField($postId, $mark, false)
            : $this->ledger->mustWait($postId, $mark)) {
                                                                           
                                                                                
                                                                            
            if ($this->processor->getStoredHash($postId) !== null) {
                $this->processor->removeHash($postId);
                Indexing_BulkIndexer::requestDrain();
                Indexing_BulkIndexer::armAfterDrainRequest($this->configStore);
            }
            return;
        }
        $this->processor->removeWithdrawal($postId);
        $initialLease = $post->post_type === "product" ? $this->initialObservation?->begin($postId) : null;
        $result = $initialLease !== null && $this->client instanceof Indexing_ObservedEmbeddingsInterface
            ? $this->client->indexObservedChunks($chunks, $initialLease)
            : $this->client->indexChunks($chunks);
        $receiptConfirmed = false;
        if ($result["error"] === null) {
            $attributeOwed = $this->attributeWorkOwed($post);
            $this->processor->storeHash($postId, $hash, $attributeOwed);
            $receiptConfirmed = $this->initialObservation?->confirmReceipt($initialLease, $postId, $hash) === true;
            if ($attributeOwed) {
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
            }
                                                                             
            $this->ledger->recordAccepted();
            $this->recordSuccess();
        } else {
                                                                 
              
                                                                             
                                                                              
                                            
                                                                   
                                                                             
                                                                             
                                                                               
                                                                              
                                                                            
                                                                    
                                                                            
                                                                          
                                              
              
                                                                             
                                                                              
                                                                                
                                                                               
              
                                                                               
                                                                             
                                                                              
                                                        
                                                                                
                                                                                
                                                                            
                        
              
                                                                                      
                                                                              
                                                                                
                                                                                
                                                                            
                                                                           
            $this->processor->removeHash($postId);

                                                                             
                                                                              
                                                                               
                                                                       
                                                                              
                                                                              
                                           
              
                                                                            
                                              
                                                                             
                                                                        
                                                                                
                                                                             
                                                                              
                                                                             
            Indexing_BulkIndexer::requestDrain();
            if ($result["error"] !== Indexing_EmbeddingsClientInterface::ERROR_CONFIG_MISSING) {
                                                                              
                                                                                
                                                                           
                                                                                 
                                                                                   
                Indexing_BulkIndexer::armAfterDrainRequest($this->configStore);
            }
            if ($result["error"] === "site_purging") {
                                                                                 
                                                                              
                                                                               
                Indexing_BulkIndexer::recordPurgeLockoutOnce($this->diagnostics);
            } else {
                $this->recordError($result["error"], "indexing: post " . $postId . " (" . $post->post_type . ") failed: " . $result["error"]);
            }
                                                                               
                                                                    
            if (!$this->ledger->isSiteClassError($result["error"])) {
                $line = $this->ledger->outcomeLine($postId, $this->ledger->recordFailure($postId, $mark), $result["error"]);
                if ($line !== null) {
                    $this->recordError($result["error"], $line);
                }
            }
        }
                                                                            
                                          
        if ($this->processor->discardSendIfProtected($postId)) {
            Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
        }
        $this->initialObservation?->settle($initialLease, $result, $receiptConfirmed);
    }

    public function onPostDeleted(int $postId): void {
        if (!$this->configStore->isSemanticEnabled()) {
            return;
        }
        $result = $this->client->deleteBySelectors(Indexing_ContentProcessor::deleteSelectorsFor($postId));
        if ($result["error"] !== null) {
            $this->recordError($result["error"], "indexing: delete post " . $postId . " failed: " . $result["error"]);
        }
        $this->processor->removeHash($postId);
    }

    public function onStatusTransition(string $newStatus, string $oldStatus, \WP_Post $post): void {
        if (!$this->configStore->isSemanticEnabled()) {
            return;
        }
        if ($oldStatus === "publish" && $newStatus !== "publish") {
                                                                                
                                                 
            if ($this->processor->isProtected($post) && $this->processor->isPublicPostType($post->post_type)) {
                $this->withdrawIfOwed($post->ID);
                return;
            }
            $attributes = $post->post_type === "product" && (\function_exists("wc_get_product")
                || (array) \get_post_meta($post->ID, Indexing_AttributeIndexerInterface::META_VERSION, false) !== []);
            $receipt = new Indexing_AttributeReceipt();
            if ($attributes) {
                if (!$receipt->ensureOwed($post->ID)) {
                    $this->onWooTaxonomyChanged();
                    $this->recordError("attribute_receipt_write_failed", "indexing: post " . $post->ID . " attribute delete debt could not be recorded");
                }
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
            }
            if ($attributes) {
                $indexer = new Indexing_AttributeIndexer(
                    $this->processor, new Indexing_WooAttributes($this->processor), $this->client, $this->configStore, $receipt
                );
                $error = $indexer->processUnpublish($post->ID);
            } else {
                $error = $this->client->deleteBySelectors(Indexing_ContentProcessor::deleteSelectorsFor($post->ID))["error"];
            }
            if ($error !== null) {
                $this->recordError($error, "indexing: unpublish post " . $post->ID . " delete failed: " . $error);
            }
            $this->processor->removeHash($post->ID);
            $current = $this->processor->readFreshPost($post->ID);
            if ($current !== null && ($this->processor->isIndexable($current) || $this->processor->isProtected($current))) {
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
            }
        }
    }

       
                                                                           
                                                                    
       
    private function withdrawIfOwed(int $postId): void {
                                                                                
                                                                               
        if (isset($this->failedDeletes[$postId])) {
            return;
        }
        $post = $this->processor->readFreshPost($postId);
        if ($post === null || !$this->processor->isWithdrawalOwed($post, $this->client->currentSiteId())) {
            return;
        }
        $result = $this->processor->withdraw($postId, $this->client);
        if ($result["indexing_owed"]) {
            Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
        }
        if ($result["error"] === null) {
            $this->recordSuccess();
            return;
        }
        $this->failedDeletes[$postId] = true;
                                                                            
                                                        
        Indexing_BulkIndexer::requestDrain();
        if ($result["error"] !== Indexing_EmbeddingsClientInterface::ERROR_CONFIG_MISSING) {
            Indexing_BulkIndexer::armAfterDrainRequest($this->configStore);
        }
        if ($result["error"] === "site_purging") {
            Indexing_BulkIndexer::recordPurgeLockoutOnce($this->diagnostics);
            return;
        }
        $this->recordError($result["error"], "indexing: post " . $postId . " protected-content delete failed: " . $result["error"]);
    }

    private function recordSuccess(): void {
        $this->diagnostics->recordSuccess(\gmdate("c"));
    }

    private function recordError(string $code, string $context): void {
        $this->diagnostics->recordError($code, $context, \gmdate("c"));
    }
}

   
                                                                                        
   
final class Indexing_ReindexPoller implements Indexing_ReindexPollerInterface {
    private const PAGE_LIMIT = 50;
                                                                            
                                                                               
                                                                               
                                                                       
                                    
    private const MAX_PAGES = 10;
    private const MAX_SENDS = 200;
    private const MAX_ENTITIES = 500;
    private const MAX_SAFE_JSON_ID = 9007199254740991;
    private const OPTION_LAST_POLL = "sole_engine_reindex_last_poll";
                                                                          
    private const OPTION_RESUME = "sole_engine_reindex_resume";

    private Indexing_ContentRecordsInterface $processor;
    private Indexing_EmbeddingsClientInterface $client;
    private Config_StoreInterface $configStore;
    private Diagnostics_StoreInterface $diagnostics;
    private Indexing_FailureLedgerInterface $ledger;
    private bool $unvisited = false;

    public function __construct(
        Indexing_ContentRecordsInterface $processor,
        Indexing_EmbeddingsClientInterface $client,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics,
        ?Indexing_FailureLedgerInterface $ledger = null
    ) {
        $this->processor = $processor;
        $this->client = $client;
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
        $this->ledger = $ledger ?? new Indexing_FailureLedger($processor);
    }

    public function hasUnvisitedPending(): bool {
        return $this->unvisited;
    }

    private function isStillFor(Indexing_ReconciliationListInterface $list): bool {
        return $this->client instanceof Indexing_ReconciliationEmbeddingsInterface
            && $this->client->reconciliationScopeIsCurrent($list->scope())
            && $this->client->currentSiteId() === $this->client->currentReconciliationSiteId();
    }

                                                                           
                                                                           
    private function queueProductAttributes(\WP_Post $post): bool {
        if ($post->post_type !== "product" || !\function_exists("wc_get_product")) {
            return false;
        }
        $receipt = new Indexing_AttributeReceipt();
        $invalidated = $receipt->ensureOwed($post->ID);
        if (!$invalidated) {
            Indexing_BulkIndexer::requestAttributeScan($this->configStore, $this->client->currentSiteId());
            $this->recordError("attribute_receipt_remove_failed", "reindex_poll: product " . $post->ID . " attribute receipt could not be invalidated");
        }
        Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
        return true;
    }

       
                                                                                         
      
                                                
       
    public function processPending(?Indexing_ReconciliationListInterface $list = null, bool $mayRemove = true): int {
                                                                         
                                                                         
                                                                            
                                                                              
                                                          
          
                                                                           
                                                                             
                                                                              
                                           
          
                                                                                
                                                                                
                                                                              
                                                                            
                                        
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            $this->unschedule();
            return 0;
        }
                                                                             
                                                            
        if ($list !== null && !$this->isStillFor($list)) {
            $this->recordError("reconciliation_scope_changed", "reindex_poll: the site or route changed; nothing was asked for");
            return 0;
        }
        $allEntities = [];
                                                              
        $scope = $list === null ? "" : $list->scope();
        $resume = \get_option(self::OPTION_RESUME);
        $cursor = \is_array($resume) && ($resume["scope"] ?? null) === $scope && \is_string($resume["at"] ?? null) ? $resume["at"] : null;
        $fetchFailed = false;
        $unsupportedCount = 0;
        $invalidIdCount = 0;
        $pagesRead = 0;
        do {
            $pagesRead++;
            $page = $this->client->fetchReindexPending($cursor, self::PAGE_LIMIT);
            if ($page["error"] !== null) {
                $this->recordError($page["error"], "reindex_poll: fetch failed: " . $page["error"]);
                                                                               
                                                            
                $fetchFailed = true;
                if ($page["error"] === "invalid_payload") {
                    \delete_option(self::OPTION_RESUME);
                    $cursor = null;
                }
                break;
            }
            foreach ($page["pending_entities"] as $entity) {
                $sourceType = isset($entity["source_type"]) && \is_string($entity["source_type"]) ? $entity["source_type"] : "";
                if ($sourceType !== "wp_post") {
                    $unsupportedCount++;
                    continue;
                }
                $entityId = $this->pendingPostId($entity["entity_id"] ?? null);
                if ($entityId === null) {
                    $invalidIdCount++;
                    continue;
                }
                $allEntities[] = [
                    "source_type" => $sourceType,
                    "entity_id" => $entityId,
                    "page" => $cursor,
                ];
            }
                                                                            
            $cursor = $page["next_cursor"];
        } while ($cursor !== null && $pagesRead < self::MAX_PAGES && \count($allEntities) < self::MAX_ENTITIES);

        if ($unsupportedCount > 0) {
            $this->recordError(
                "reindex_poll_unsupported_source_type",
                "reindex_poll: skipped " . $unsupportedCount . " non-wp_post entities"
            );
        }
        if ($invalidIdCount > 0) {
            $this->recordError(
                "reindex_poll_invalid_entity_id",
                "reindex_poll: skipped " . $invalidIdCount . " entities with invalid entity_id"
            );
        }

        $processed = 0;
        $sent = 0;
                                                                              
        $capped = false;
        $cappedPage = null;
        $page = $allEntities === [] ? null : $allEntities[0]["page"];
        foreach ($allEntities as $entity) {
                                                                                  
            if (!$capped && $entity["page"] !== $page) {
                $page = $entity["page"];
                \update_option(self::OPTION_RESUME, ["scope" => $scope, "at" => $page], false);
            }
                                                                               
            if ($list !== null && !$this->isStillFor($list)) {
                $this->recordError("reconciliation_scope_changed", "reindex_poll: the site or route changed; the run stopped");
                return $processed;
            }
            $entityId = (int) $entity["entity_id"];
                                                                        
            $post = $this->processor->readFreshPost($entityId);
                                                                               
                                                                   
            if ($post === null) {
                continue;
            }
            $protected = $this->processor->isProtected($post) && $this->processor->isPublicPostType($post->post_type);
            if (!$mayRemove && ($protected || !$this->processor->isIndexable($post))) {
                continue;
            }
                                                                            
                                                                 
            if ($protected) {
                $processed++;
                $this->withdrawListed($entityId);
                continue;
            }
            if (!$this->processor->isIndexable($post)) {
                $processed++;
                                                                      
                                                                        
                                                                      
                                                                           
                                                                            
                                                                               
                                                              
                                                                               
                                                                               
                                                                              
                                                                               
                $separateAttributes = $post->post_type === "product"
                    && $post->post_status !== "publish" && $post->post_status !== "auto-draft"
                    && !$this->processor->isProtected($post)
                    && (\function_exists("wc_get_product")
                        || (array) \get_post_meta($entityId, Indexing_AttributeIndexerInterface::META_VERSION, false) !== []);
                if ($separateAttributes) {
                                                                        
                                                                            
                    if (!(new Indexing_AttributeReceipt())->ensureOwed($entityId)) {
                        Indexing_BulkIndexer::requestAttributeScan($this->configStore, $this->client->currentSiteId());
                        $this->recordError("attribute_receipt_write_failed", "reindex_poll: product " . $entityId . " delete debt could not be recorded");
                    }
                    Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
                }
                $deleteResult = $this->client->deleteBySelectors(
                    Indexing_ContentProcessor::deleteSelectorsFor($entityId, includeAttributes: !$separateAttributes)
                );
                if ($deleteResult["error"] !== null) {
                    $this->recordError(
                        $deleteResult["error"],
                        "reindex_poll: post " . $entityId . " cleanup delete failed: " . $deleteResult["error"]
                    );
                }
                if ($post->post_type === "product") {
                    $this->repairOvertakenProductCleanup($entityId, $deleteResult["site_id"], !$separateAttributes);
                }
                continue;
            }
            if ($post->post_type === "product" && !$this->ledger->moveLegacyAttributeHistory(
                $post->ID, $this->client->currentSiteId(), new Indexing_AttributeReceipt()
            )) {
                $this->recordError("attribute_history_migration_failed", "reindex_poll: product " . $post->ID . " legacy attribute history could not be transferred");
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
                continue;
            }
            $hash = $this->processor->computeContentHash($post);
            $hasAttributes = $this->queueProductAttributes($post);
            $chunks = $this->processor->buildChunkPayload($post, $hash);
            if (\count($chunks) === 0) {
                $processed++;
                $this->processor->storeHash($post->ID, $hash, $hasAttributes);
                if ($hasAttributes) {
                    $this->ledger->clearFieldFailure($post->ID, false);
                }
                continue;
            }
                                                                             
                                                                           
                                                                              
                                                                            
            $mark = \substr($hash, 0, 16);
            if ($this->ledger->mustWait($entityId, $mark)) {
                continue;
            }
            if ($sent >= self::MAX_SENDS) {
                if (!$capped) {
                    $capped = true;
                    $cappedPage = $entity["page"];
                }
                continue;
            }
            $processed++;
            $sent++;
            $this->processor->removeWithdrawal($post->ID);
            $result = $this->client->indexChunks($chunks);
            if ($result["error"] === null) {
                $this->processor->storeHash($post->ID, $hash, $hasAttributes);
                if ($hasAttributes) {
                    $this->ledger->clearFieldFailure($post->ID, false);
                }
                                                                                 
                $this->ledger->recordAccepted();
            } else {
                                                                            
                                                                               
                                                                              
                                                                               
                                                                                
                                             
                $latest = $this->processor->readFreshPost($entityId);
                if ($latest !== null && $this->processor->needsIndexing($latest)) {
                    $this->processor->removeHash($entityId);
                    Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
                }
            }
            if ($this->processor->discardSendIfProtected($post->ID)) {
                Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
            }
            if ($result["error"] !== null) {
                if ($result["error"] === "site_purging") {
                                                                            
                                                                                
                                                                                 
                                                                             
                                                                
                    Indexing_BulkIndexer::recordPurgeLockoutOnce($this->diagnostics);
                } else {
                    $this->recordError($result["error"], "reindex_poll: post " . $entityId . " reindex failed: " . $result["error"]);
                }
                                                                          
                                                                                 
                                                                                 
                                          
                if (!$this->ledger->isSiteClassError($result["error"])) {
                    $line = $this->ledger->outcomeLine($entityId, $this->ledger->recordFailure($entityId, $mark), $result["error"]);
                    if ($line !== null) {
                        $this->recordError($result["error"], $line);
                    }
                }
                continue;
            }
            $this->recordSuccess();
        }

                                                                              
                                                                                
                                                                             
                                           
        \update_option(self::OPTION_LAST_POLL, (string) \time(), false);
        $next = $capped ? $cappedPage : $cursor;
                                                                                
        $this->unvisited = !$fetchFailed && ($capped || $cursor !== null);
        if ($next === null) {
            \delete_option(self::OPTION_RESUME);
        } else {
            \update_option(self::OPTION_RESUME, ["scope" => $scope, "at" => $next], false);
        }
        return $processed;
    }

                                                                         
                                                                              
    private function pendingPostId(mixed $value): ?int {
        if (\is_int($value)) {
            return $value > 0 && $value <= self::MAX_SAFE_JSON_ID ? $value : null;
        }
        if (!\is_string($value) || \preg_match('/\A[1-9][0-9]*\z/', $value) !== 1) {
            return null;
        }
        $id = \filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return \is_int($id) && (string) $id === $value ? $id : null;
    }

    public function getLastPoll(): ?string {
        $value = \get_option(self::OPTION_LAST_POLL);
        if (\is_string($value) && $value !== "") {
            return $value;
        }
        return null;
    }

    public function maybeSchedule(): void {
                                                                               
                                                                      
                                                                       
                                                                           
                                                          
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            $this->unschedule();
            return;
        }
                                                                            
        if (\wp_get_schedule(self::CRON_HOOK) === "daily") {
            return;
        }
        \wp_unschedule_hook(self::CRON_HOOK);
        if (\wp_schedule_event(\time(), "daily", self::CRON_HOOK) === false) {
                                                                               
            if (\get_option("sole_engine_reconcile_schedule_failed") !== \gmdate("Y-m-d")) {
                \update_option("sole_engine_reconcile_schedule_failed", \gmdate("Y-m-d"), false);
                $this->recordError("reconciliation_schedule_failed", "reindex_poll: the daily check could not be scheduled");
            }
        }
    }

    private function unschedule(): void {
        \wp_unschedule_hook(self::CRON_HOOK);
    }

    private function withdrawListed(int $postId): void {
        $result = $this->processor->withdraw($postId, $this->client);
                                                                        
        if ($result["indexing_owed"] || $result["error"] !== null) {
            Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
        }
        if ($result["error"] === null) {
            $this->recordSuccess();
            return;
        }
        if ($result["error"] === "site_purging") {
            Indexing_BulkIndexer::recordPurgeLockoutOnce($this->diagnostics);
            return;
        }
        $this->recordError($result["error"], "reindex_poll: post " . $postId . " protected-content delete failed: " . $result["error"]);
    }

    private function repairOvertakenProductCleanup(int $postId, ?string $site, bool $attributesDeleted): void {
        $post = $this->processor->readFreshPost($postId);
        if ($site === null || $site !== $this->client->currentSiteId()
            || $post === null || !$this->processor->isIndexable($post)) {
            return;
        }
                                                                             
                                                                              
        \wp_cache_delete($postId, "post_meta");
        $hash = $this->processor->getStoredHash($postId);
        $ready = $hash === null || $this->processor->removeHashIfStill($postId, $hash);
        $attributesReady = true;
        if ($attributesDeleted) {
            $receipt = new Indexing_AttributeReceipt();
            $rows = $receipt->rows($postId);
                                                                             
                                                                            
            $attributesReady = $rows !== null && ($rows === [] || $receipt->ensureOwed($postId));
        }
        if (!$attributesReady || !$ready) {
            $this->recordError("reindex_cleanup_repair_failed", "reindex_poll: post " . $postId . " repair after an overlapping delete needs retry");
            Indexing_BulkIndexer::requestAttributeScan($this->configStore, $site);
        }
        Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
    }

    private function recordSuccess(): void {
        $this->diagnostics->recordSuccess(\gmdate("c"));
    }

    private function recordError(string $code, string $context): void {
        $this->diagnostics->recordError($code, $context, \gmdate("c"));
    }
}

   
                                                                                
                                                                              
                                                                               
                                                                      
  
                                                                              
                                  
   
final class Indexing_DailyReconciliation implements Indexing_DailyReconciliationInterface {
    private const OPTION_STATE = "sole_engine_reconcile_state";
                                                            
    private const MAX_FIELDS = 32;
                                                              
    private const RUN_SECONDS = 20;
                                                                             
    private const MAX_RUNS = 500;
    private const CONTINUE_AFTER = 60;
                                                                          
    private const RETRY_AFTER = 3600;

    private Indexing_ReconciliationListReaderInterface $listReader;
    private Indexing_ReconciliationEmbeddingsInterface&Indexing_ReconciliationCompareInterface $client;
    private Indexing_ReindexPollerInterface $pending;
    private Indexing_SpacePollerInterface $space;
    private Indexing_ContentRecordsInterface $processor;
    private Indexing_ReconciliationSourceReaderInterface $source;
    private Indexing_ReconciliationFieldsInterface $fields;
    private Indexing_WooAttributesInterface $attributes;
    private Config_StoreInterface $configStore;
    private Diagnostics_StoreInterface $diagnostics;
    private int $runSeconds;

    public function __construct(
        Indexing_ReconciliationListReaderInterface $listReader,
        Indexing_ReconciliationEmbeddingsInterface&Indexing_ReconciliationCompareInterface $client,
        Indexing_ReindexPollerInterface $pending,
        Indexing_SpacePollerInterface $space,
        Indexing_ContentRecordsInterface $processor,
        Indexing_ReconciliationSourceReaderInterface $source,
        Indexing_ReconciliationFieldsInterface $fields,
        Indexing_WooAttributesInterface $attributes,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics,
        int $runSeconds = self::RUN_SECONDS
    ) {
        $this->listReader = $listReader;
        $this->client = $client;
        $this->pending = $pending;
        $this->space = $space;
        $this->processor = $processor;
        $this->source = $source;
        $this->fields = $fields;
        $this->attributes = $attributes;
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
        $this->runSeconds = $runSeconds;
    }

    public function run(): void {
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            \wp_unschedule_hook(Indexing_ReindexPollerInterface::CRON_HOOK);
            return;
        }
        $list = $this->listReader->read();
        if ($list === null) {
            $this->withoutList();
            return;
        }
        $state = $this->state($list->scope(), \gmdate("Y-m-d"));
        $state["runs"]++;
                                                                          
                                       
        $this->save($state);
        if ($state["runs"] < self::MAX_RUNS) {
            $this->scheduleContinuation(self::RETRY_AFTER);
        }
                                                                             
                                      
        if (!$state["submitted"] && $list->ids() !== []) {
            $result = $this->client->submitReconciliation($list, $state["day"]);
            if ($result["error"] === null) {
                $state["submitted"] = true;
                $this->save($state);
            } else {
                $this->recordError($result["error"], "reconcile: the Engine did not take today's list: " . $result["error"]);
            }
        }
        $ids = $list->ids();
        $failed = false;
        $more = false;
                                                                               
                                                                              
        if ($ids !== []) {
                                                                        
            if ($state["submitted"]) {
                $compared = $this->compare($list, $state);
                $failed = $compared === null;
                $more = $compared === true;
            }
            if (!$state["spaceChecked"]) {
                $this->space->processPoll();
                $state["spaceChecked"] = true;
                $this->save($state);
            }
            $this->pending->processPending($list);
            $more = $more || $this->pending->hasUnvisitedPending();
        }
                                                                            
                            
        $state["done"] = !$more && !$failed && ($ids === [] || $state["after"] >= \max($ids));
        $this->save($state);
        \wp_clear_scheduled_hook(Indexing_ReindexPollerInterface::CRON_HOOK, ["continue"]);
        if (($more || $failed) && $state["runs"] < self::MAX_RUNS) {
            $this->scheduleContinuation($failed ? self::RETRY_AFTER : self::CONTINUE_AFTER);
        }
    }

       
                                                                              
                                                                             
                                                                         
                                                                           
       
    private function withoutList(): void {
        if (!$this->client->reconciliationSiteDiverges()) {
            $this->recordError("reconciliation_list_unavailable", "reconcile: the list of published posts could not be read; nothing was removed");
            return;
        }
        $this->recordError("reconciliation_site_unverified", "reconcile: WP_HOME differs from the stored home address, so this install is not reconciled");
        $this->space->processPoll();
        $this->pending->processPending(null, false);
        if ($this->pending->hasUnvisitedPending()) {
            $this->scheduleContinuation(self::RETRY_AFTER);
        }
    }

    private function scheduleContinuation(int $delay): void {
        if (!\wp_next_scheduled(Indexing_ReindexPollerInterface::CRON_HOOK, ["continue"])
            && \wp_schedule_single_event(\time() + $delay, Indexing_ReindexPollerInterface::CRON_HOOK, ["continue"]) === false) {
            $this->recordError("reconciliation_schedule_failed", "reconcile: the next part could not be scheduled; tomorrow's run resumes it");
        }
    }

                                            
    private function save(array $state): void {
        \update_option(self::OPTION_STATE, $state, false);
    }

       
                                                                            
                                                          
      
                                                                                                           
       
    private function state(string $scope, string $day): array {
        $stored = \get_option(self::OPTION_STATE);
        $fresh = ["scope" => $scope, "day" => $day, "after" => 0, "submitted" => false, "spaceChecked" => false, "done" => false, "runs" => 0];
        if (!\is_array($stored) || ($stored["scope"] ?? null) !== $scope || !\is_int($stored["after"] ?? null)
            || !\is_int($stored["runs"] ?? null) || !\is_bool($stored["done"] ?? null)) {
            return $fresh;
        }
        $after = $stored["done"] ? 0 : $stored["after"];
        if (($stored["day"] ?? null) !== $day) {
            return \array_merge($fresh, ["after" => $after]);
        }
        return ["scope" => $scope, "day" => $day, "after" => $after, "submitted" => ($stored["submitted"] ?? null) === true,
            "spaceChecked" => ($stored["spaceChecked"] ?? null) === true, "done" => false, "runs" => $stored["runs"]];
    }

       
                                                                            
                                                             
      
                                                                                                                 
                                                                               
                                      
       
    private function compare(Indexing_ReconciliationListInterface $list, array &$state): ?bool {
        $deadline = \microtime(true) + $this->runSeconds;
        $batch = [];
        $last = $state["after"];
        $unverified = 0;
        $more = false;
        foreach ($list->ids() as $id) {
            if ($id <= $state["after"]) {
                continue;
            }
            $fields = $this->fieldsFor($id);
            if ($fields === null) {
                $unverified++;
                $fields = [];
            }
            if (\count($batch) + \count($fields) > self::MAX_FIELDS) {
                if (!$this->compareBatch($batch, $list->scope())) {
                    return null;
                }
                $batch = [];
                $state["after"] = $last;
                $this->save($state);
            }
            $batch = \array_merge($batch, $fields);
            $last = $id;
                                                                             
                                            
            if (\microtime(true) >= $deadline) {
                $more = $id < \max($list->ids());
                break;
            }
        }
        if ($batch !== [] && !$this->compareBatch($batch, $list->scope())) {
            return null;
        }
        $state["after"] = $last;
        $this->save($state);
        if ($unverified > 0) {
            $this->recordError("reconciliation_posts_unverified", "reconcile: " . $unverified . " posts could not be checked (too large, unreadable or not UTF-8)");
        }
        return $more;
    }

       
                                                                             
                                                                             
      
                                         
       
    private function fieldsFor(int $id): ?array {
        try {
            $source = $this->source->read($id);
            if ($source === null) {
                return null;
            }
            if (!$this->processor->isIndexable($source->post())) {
                return [];
            }
            $snapshot = $source->post()->post_type === "product" ? $this->attributes->snapshot($id) : null;
            return $this->fields->fields($source->post(), $snapshot, $source->receipt(), $source->receiptRead());
        } catch (\Throwable $exception) {
            return null;
        }
    }

                                                  
    private function compareBatch(array $batch, string $scope): bool {
        $result = $this->client->compareReconciliationFields($batch, $scope);
        if ($result["fields"] === null) {
            $this->recordError((string) $result["error"], "reconcile: comparison failed: " . $result["error"]);
            return false;
        }
        $this->repair($result["fields"]);
        return true;
    }

       
                                                                            
      
                                                
       
    private function repair(array $results): void {
        $content = [];
        $attributes = [];
        foreach ($results as $result) {
            if ($result["presence"] !== "missing" && $result["presence"] !== "inconsistent") {
                continue;
            }
            if ($result["field"] === Indexing_SearchHitResolverInterface::FIELD_PRODUCT_ATTRIBUTES) {
                $attributes[(int) $result["entity_id"]] = true;
            } else {
                $content[(int) $result["entity_id"]] = true;
            }
        }
        if ($content === [] && $attributes === []) {
            return;
        }
        foreach (\array_keys($content) as $id) {
            $hash = $this->processor->getStoredHash($id);
            if ($hash !== null && !$this->processor->removeHashIfStill($id, $hash)) {
                $this->recordError("reconciliation_repair_failed", "reconcile: post " . $id . " could not be queued again");
            }
        }
        foreach (\array_keys($attributes) as $id) {
            if (!(new Indexing_AttributeReceipt())->ensureOwed($id)) {
                $this->recordError("reconciliation_repair_failed", "reconcile: product " . $id . " attributes could not be queued again");
            }
        }
        Indexing_BulkIndexer::requestDrainAndArm($this->configStore);
    }

    private function recordError(string $code, string $context): void {
        $this->diagnostics->recordError($code, $context, \gmdate("c"));
    }
}

   
                                                     
   
final class Indexing_Schedule implements Indexing_ScheduleInterface {
    private Config_StoreInterface $configStore;
    private Indexing_BulkIndexerInterface $bulkIndexer;
    private Indexing_ReindexPollerInterface $reindexPoller;

    public function __construct(
        Config_StoreInterface $configStore,
        Indexing_BulkIndexerInterface $bulkIndexer,
        Indexing_ReindexPollerInterface $reindexPoller
    ) {
        $this->configStore = $configStore;
        $this->bulkIndexer = $bulkIndexer;
        $this->reindexPoller = $reindexPoller;
    }

    public function seed(): void {
        Indexing_BulkIndexer::seedBootOptions();
    }

    public function stopAll(): void {
                                                                                         
                                                                                
                                    
        $this->unschedule(Indexing_ReindexPollerInterface::CRON_HOOK);
        $this->unschedule(Indexing_BulkIndexerInterface::CRON_HOOK);
        $this->unschedule(Indexing_SpacePollerInterface::CRON_HOOK);
    }

    public function armOnRequest(): void {
                                                                                
          
                                                                              
                                                                            
          
                                                                                
                                                                               
                                                                           
                                                                          
                                                                   
                                                                        
                                                                              
                                                   
        Indexing_BulkIndexer::requestUpgradeDrainOnce($this->configStore);
        $this->bulkIndexer->armIfWorkRequested();
                                                                             
                                                 
        $this->reindexPoller->maybeSchedule();
                                                                           
                                                                           
        $this->unschedule(Indexing_SpacePollerInterface::CRON_HOOK);
    }

    private function unschedule(string $hook): void {
        $next = \wp_next_scheduled($hook);
        if ($next !== false) {
            \wp_unschedule_event($next, $hook);
        }
    }
}

   
                                                                      
                                                                       
                                                                      
                                                                         
  
                                                                     
                                                                    
                                                                   
                    
  
                                                                      
                                                                         
                                                                      
                                                                        
                                                              
                                                               
                                                                       
   
final class Indexing_SearchHitResolver implements Indexing_SearchHitResolverInterface {
    private Indexing_ContentRecordsInterface $processor;
    private Indexing_WooAttributesInterface $attributes;

                                                                                                   
    private array $chunkCache = [];

    public function __construct(Indexing_ContentRecordsInterface $processor, ?Indexing_WooAttributesInterface $attributes = null) {
        $this->processor = $processor;
        $this->attributes = $attributes ?? new Indexing_WooAttributes($processor);
    }

    public function isIndexable(\WP_Post $post): bool {
        return $this->processor->isIndexable($post);
    }

    public function isProtected(\WP_Post $post): bool {
        return $this->processor->isProtected($post);
    }

                                                                              
                                                                         
    public function isHitVersionCurrent(\WP_Post $post, string $version): bool {
        if ($version === $this->processor->computeContentHash($post)) {
            return true;
        }
        return $version === $this->processor->computeLegacyHash($post)
            && $version === $this->processor->getStoredHash($post->ID);
    }

    public function resolveAttributeHit(\WP_Post $post, string $version, int $chunkOrd): ?string {
        if ($post->post_type !== "product" || $chunkOrd !== 0 || !$this->processor->isIndexable($post)) {
            return null;
        }
        $text = $this->attributes->snapshot($post->ID);
        if ($text === null || $text === "" || $this->attributes->version($text) !== $version) {
            return null;
        }
        return $text;
    }

    public function resolveChunkText(\WP_Post $post, string $field, int $chunkOrd): ?string {
        $map = $this->getChunkMap($post);
        if (!isset($map[$field][$chunkOrd])) {
            return null;
        }
        return $map[$field][$chunkOrd];
    }

       
                                                
       
    private function getChunkMap(\WP_Post $post): array {
        if (isset($this->chunkCache[$post->ID])) {
            return $this->chunkCache[$post->ID];
        }
        $map = [];
        foreach ($this->processor->chunkPost($post) as $chunk) {
            $map[$chunk["field"]][$chunk["chunk_ord"]] = $chunk["text"];
        }
        $this->chunkCache[$post->ID] = $map;
        return $map;
    }
}

   
                                                                      
                                         
  
                                                                       
                                                                          
                                                                         
                                                                         
                                                                          
                                                                            
                                                                          
                                                                         
                                                                        
  
                                                                      
                                                                            
                                                      
  
                                                                          
                                                                           
                                                                            
                                                          
   
final class Indexing_SpacePoller implements Indexing_SpacePollerInterface {
    private const OPTION_SPACE_IDENTITY = "sole_engine_space_identity";
    private const OPTION_LAST_POLL = "sole_engine_space_last_poll";

    private Indexing_EmbeddingsClientInterface $client;
    private Indexing_BulkIndexerInterface $bulkIndexer;
    private Config_StoreInterface $configStore;
    private Diagnostics_StoreInterface $diagnostics;

    public function __construct(
        Indexing_EmbeddingsClientInterface $client,
        Indexing_BulkIndexerInterface $bulkIndexer,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics
    ) {
        $this->client = $client;
        $this->bulkIndexer = $bulkIndexer;
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
    }

       
                                                                              
                      
      
                      
                                                     
                                                                       
                                                                          
                                               
                                                                       
                                                                                
                                                                             
                                                                            
                                           
                                                                      
                                                                       
      
                                                                           
                                                                               
                                                                               
                                                                            
                                                                    
      
                                                             
       
    public function processPoll(): int {
                                                                            
                                                                             
                                                                                 
                                                                              
                                                                            
                                                                               
                                                                        
                     
        if (!Indexing_BulkIndexer::configurationIsUsable($this->configStore)) {
            return 0;
        }
                                                                          
                                                           
        Indexing_BulkIndexer::requestAttributeDiscovery($this->configStore, true);
        $space = $this->client->fetchSpace();
        if ($space["error"] !== null) {
            $this->recordError($space["error"], "space_poll: fetch failed: " . $space["error"]);
            return 0;
        }
                                                                                
                                                                              
                                                                               
                                                                          
        $current = \wp_json_encode(["model_id" => $space["model_id"], "version" => $space["version"]]);
        $stored = \get_option(self::OPTION_SPACE_IDENTITY);

        if (!\is_string($stored) || $stored === "") {
            \update_option(self::OPTION_SPACE_IDENTITY, $current, false);
                                                                  
                                                                            
                                                                             
                               
            $this->recordError(
                "space_identity_seeded",
                "space_poll: baseline embedding-space identity seeded (no reindex)"
            );
            \update_option(self::OPTION_LAST_POLL, (string) \time(), false);
            return 0;
        }

        if ($stored === $current) {
            \update_option(self::OPTION_LAST_POLL, (string) \time(), false);
            return 0;
        }

                                                                               
        $pending = $this->bulkIndexer->reindexAll();
        if ($pending === null) {
                                                                      
              
                                                                          
                                                                               
                                                                                 
                                                                                
                                                                             
                                                                              
                                                                               
                                                   
              
                                                                                
                                  
            $cleared = !$this->bulkIndexer->anyReceiptSurvives();
            $this->recordError(
                $cleared ? "space_reindex_count_unreadable" : "space_reindex_refused",
                $cleared
                    ? "space_poll: the corpus WAS cleared and the drain IS armed; the queue depth "
                        . "could not be read, so the baseline is not advanced and the next poll "
                        . "will confirm"
                    : "space_poll: space changed but the reindex did not happen; baseline not "
                        . "advanced, will retry next poll"
            );
            return 0;
        }
                                                                              
                                                                                 
                                                                                
                                                                                 
                                                                                   
                                                                                 
                                                                               
        if (!$this->configurationStillUsableAfterReindex()) {
                                                                             
                                                                                 
                                                                               
                                                                               
                                                                               
                                                           
            $this->recordError(
                "space_reindex_abandoned",
                "space_poll: the configuration became unusable after the reindex was queued; "
                    . "baseline not advanced, will retry next poll"
            );
            return 0;
        }
                                                                                 
                                                                              
                                                                             
                                                                                 
                                                                             
                                                                                
        if ($pending > 0 && !$this->bulkIndexer->isBulkScheduled()) {
            $this->recordError(
                "space_reindex_unscheduled",
                "space_poll: space changed but the bulk reindex cron is not scheduled; baseline not advanced, will retry next poll"
            );
            return 0;
        }
        \update_option(self::OPTION_SPACE_IDENTITY, $current, false);
        $this->recordError(
            "space_changed_reindex",
            "space_poll: embedding space changed (" . $stored . " -> " . $current . "); full reindex queued (" . $pending . " posts)"
        );
        \update_option(self::OPTION_LAST_POLL, (string) \time(), false);
        return 1;
    }

       
                                                                          
      
                                                                              
                                                                                 
                                                                    
                                                                             
                                                                     
                                                                             
                                                                           
                                                           
      
                                                                              
                                                                               
      
                                                                                 
                                                                              
                                                                          
       
    private function configurationStillUsableAfterReindex(): bool {
        return Indexing_BulkIndexer::configurationIsUsable($this->configStore);
    }

    public function getLastPoll(): ?string {
        $value = \get_option(self::OPTION_LAST_POLL);
                                                                              
                                                                              
                                                            
        if (\is_string($value) && $value !== "" && \is_numeric($value)) {
            return $value;
        }
        return null;
    }

    public function getSpaceIdentity(): ?string {
        $value = \get_option(self::OPTION_SPACE_IDENTITY);
        if (\is_string($value) && $value !== "") {
            return $value;
        }
        return null;
    }

    private function recordError(string $code, string $context): void {
        $this->diagnostics->recordError($code, $context, \gmdate("c"));
    }
}

                                                                              
final class Indexing_WooAttributes implements Indexing_WooAttributesInterface {
    private Indexing_ContentRecordsInterface $processor;

    public function __construct(Indexing_ContentRecordsInterface $processor) {
        $this->processor = $processor;
    }

    public function version(string $text): string {
        return \hash("sha256", "\0sole-engine-attributes-v1:" . $text);
    }

    public function retryHash(\WP_Post $post): string {
        $text = $this->snapshot($post->ID);
        $attributes = $text === null ? "unavailable" : $this->version($text);
        return \hash("sha256", $this->processor->encodeVersionInput($post) . "\0attributes:" . $attributes);
    }

    public function snapshot(int $postId): ?string {
        try {
            return $this->readSnapshot($postId);
        } catch (\Throwable $error) {
                                                                                  
            return null;
        }
    }

    private function readSnapshot(int $postId): ?string {
        if ($postId <= 0 || !\function_exists("wc_get_product") || !\function_exists("wc_get_text_attributes")) {
            return null;
        }
        $stored = $this->storedAttributes($postId);
        if ($stored === null) {
            return null;
        }
                                                                                
        \wp_cache_delete($postId, "posts");
        \wp_cache_delete($postId, "post_meta");
        $product = \wc_get_product($postId);
        if (!\is_object($product) || !\method_exists($product, "get_attributes")) {
            return null;
        }
        $attributes = $product->get_attributes("edit");
        if (!\is_array($attributes)) {
            return null;
        }
        $expected = [];
        $sequence = 0;
        foreach ($stored as $entry) {
            if (!\is_array($entry) || !isset($entry["name"], $entry["is_visible"], $entry["is_taxonomy"])
                || !\is_string($entry["name"]) || $entry["name"] === "") {
                return null;
            }
            $visible = $this->flag($entry["is_visible"]);
            $taxonomy = $this->flag($entry["is_taxonomy"]);
            if ($visible === null || $taxonomy === null) {
                return null;
            }
            if (!$visible) {
                continue;
            }
            if (isset($expected[$entry["name"]])
                || (!$taxonomy && (!isset($entry["value"]) || !\is_string($entry["value"])))) {
                return null;
            }
            $position = $entry["position"] ?? 0;
            if ((!\is_int($position) && !(\is_string($position) && \ctype_digit($position))) || (int) $position < 0) {
                return null;
            }
            $entry["sole_position"] = (int) $position;
            $entry["sole_sequence"] = $sequence++;
            $expected[$entry["name"]] = $entry;
        }
        $snapshot = [];
        foreach ($attributes as $attribute) {
            if (!\is_object($attribute) || !\method_exists($attribute, "get_name")
                || !\method_exists($attribute, "get_visible") || !\method_exists($attribute, "is_taxonomy")
                || !\method_exists($attribute, "get_options")) {
                return null;
            }
            $name = $attribute->get_name();
            $visible = $attribute->get_visible();
            $taxonomy = $attribute->is_taxonomy();
            if (!\is_string($name) || !\is_bool($visible) || !\is_bool($taxonomy)) {
                return null;
            }
            if (!$visible) {
                continue;
            }
            if (!isset($expected[$name]) || $this->flag($expected[$name]["is_taxonomy"]) !== $taxonomy) {
                return null;
            }
                                                                             
                                                                     
            $label = $taxonomy ? $this->taxonomyLabel($name) : $name;
            if ($label === null) {
                return null;
            }
                                                                               
                                                                            
            $entry = $expected[$name];
            $values = $taxonomy ? $this->taxonomyValues($postId, $name) : \wc_get_text_attributes($entry["value"]);
            unset($expected[$name]);
            if (!\is_array($values)) {
                return null;
            }
            foreach ($values as &$value) {
                if (!\is_string($value) || !\mb_check_encoding($value, "UTF-8")) {
                    return null;
                }
                                                                              
                                                                            
                $value = \htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, "UTF-8", true);
            }
            unset($value);
            $snapshot[] = ["visible" => true, "label" => $label, "values" => $values,
                "position" => $entry["sole_position"], "sequence" => $entry["sole_sequence"]];
        }
        \usort($snapshot, static fn(array $a, array $b): int => ($a["position"] <=> $b["position"]) ?: ($a["sequence"] <=> $b["sequence"]));
        foreach ($expected as $name => $entry) {
            if ($this->flag($entry["is_taxonomy"]) !== true || $this->taxonomyWasDeleted($name) !== true) {
                return null;
            }
        }
        return $this->processor->formatAttributes($snapshot);
    }

                                                                       
                                                                            
    private function taxonomyWasDeleted(string $taxonomy): ?bool {
        global $wpdb;
        if (!\str_starts_with($taxonomy, "pa_") || \strlen($taxonomy) <= 3
            || !Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->prefix)) {
            return null;
        }
        $sql = $wpdb->prepare(
            "SELECT attribute_label FROM {$wpdb->prefix}woocommerce_attribute_taxonomies WHERE attribute_name = %s",
            \substr($taxonomy, 3)
        );
        if (!\is_string($sql)) {
            return null;
        }
        $rows = $this->queryRows($sql);
        return $rows === null ? null : $rows === [];
    }

                                                                             
    private function storedAttributes(int $postId): ?array {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->postmeta)) {
            return null;
        }
        $sql = $wpdb->prepare("SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s", $postId, "_product_attributes");
        if (!\is_string($sql)) {
            return null;
        }
        $rows = $this->queryRows($sql);
        if ($rows === null || \count($rows) > 1) {
            return null;
        }
        if ($rows === []) {
            return [];
        }
        $row = \reset($rows);
        if (!\is_object($row) || !isset($row->meta_value) || !\is_string($row->meta_value)) {
            return null;
        }
        $value = \maybe_unserialize($row->meta_value);
        return \is_array($value) ? $value : null;
    }

                                
    private function taxonomyValues(int $postId, string $taxonomy): ?array {
        global $wpdb;
        if (!Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->term_relationships, $wpdb->term_taxonomy, $wpdb->terms)) {
            return null;
        }
        $sql = $wpdb->prepare(
            "SELECT t.name FROM {$wpdb->term_relationships} r
             INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = r.term_taxonomy_id
             INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
             WHERE r.object_id = %d AND tt.taxonomy = %s ORDER BY t.name, t.term_id",
            $postId,
            $taxonomy
        );
        if (!\is_string($sql)) {
            return null;
        }
        $rows = $this->queryRows($sql);
        if ($rows === null) {
            return null;
        }
        $values = [];
        foreach ($rows as $row) {
            if (!\is_object($row) || !isset($row->name) || !\is_string($row->name)) {
                return null;
            }
            $values[] = \html_entity_decode($row->name, ENT_QUOTES | ENT_HTML5, "UTF-8");
        }
        return $values;
    }

    private function taxonomyLabel(string $taxonomy): ?string {
        global $wpdb;
        if (!\str_starts_with($taxonomy, "pa_") || \strlen($taxonomy) <= 3
            || !Indexing_Wpdb::isAskable($wpdb) || !isset($wpdb->prefix)) {
            return null;
        }
        $sql = $wpdb->prepare(
            "SELECT attribute_label FROM {$wpdb->prefix}woocommerce_attribute_taxonomies WHERE attribute_name = %s",
            \substr($taxonomy, 3)
        );
        if (!\is_string($sql)) {
            return null;
        }
        $rows = $this->queryRows($sql);
        if ($rows === null || \count($rows) !== 1) {
            return null;
        }
        $row = \reset($rows);
        return \is_object($row) && isset($row->attribute_label) && \is_string($row->attribute_label)
            && $row->attribute_label !== "" ? $row->attribute_label : null;
    }

                             
    private function queryRows(string $sql): ?array {
        global $wpdb;
        if (!\method_exists($wpdb, "query")) {
            return null;
        }
        $count = $wpdb->query($sql);
        if (!\is_int($count) || $count < 0 || !isset($wpdb->last_result) || !\is_array($wpdb->last_result)
            || \count($wpdb->last_result) !== $count || !empty($wpdb->last_error)) {
            return null;
        }
        return $wpdb->last_result;
    }

    private function flag(mixed $value): ?bool {
        if ($value === true || $value === 1 || $value === "1") {
            return true;
        }
        if ($value === false || $value === 0 || $value === "0") {
            return false;
        }
        return null;
    }
}

   
                                                                    
            
  
                                                                         
                                                                        
                                                                         
                                                                             
                                                                          
                                                                       
                                                                         
  
                                                                           
                                                                   
                                                                         
                                                                             
                                                                         
                  
   
final class Indexing_Wpdb implements Indexing_WpdbInterface {
    public static function isAskable(mixed $wpdb): bool {
        if (!isset($wpdb) || !\is_object($wpdb) || !\method_exists($wpdb, "get_var")) {
            return false;
        }
        if (\property_exists($wpdb, "ready") && $wpdb->ready === false) {
            return false;
        }
        if (\method_exists($wpdb, "flush")) {
            $wpdb->flush();
        }
        return true;
    }
}
