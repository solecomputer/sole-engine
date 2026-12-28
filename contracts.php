<?php

declare(strict_types=1);

                                                                         
                                                                               
                                                         
  
                                                                               
                                                                              
                                                                                
                                                                 

namespace {
    if (!defined("ABSPATH")) {
        exit;
    }

                                                        
    interface SoleEngineLLMInterface {
        public function submit(string $callerId, string $taskName, string $mainPayload, ?array $options = null): SoleEngineJobTicketInterface;
        public function getResult(string $jobId): SoleEngineReplyStringInterface;
    }

                                                      
    interface SoleEngineSemanticInterface {
        public function submit(string $callerId, string $taskName, string $mainPayload, ?array $options = null): SoleEngineJobTicketInterface;
        public function getResult(string $jobId): SoleEngineReplyStringInterface;
        public function getSiteId(): string;
    }

                                                                                
    interface SoleEngineCredentialReadinessInterface {
        public const STATE_MISSING = "missing";
        public const STATE_UNVERIFIED = "unverified";
        public const STATE_INVALID = "invalid";
        public const STATE_VERIFIED = "verified";

        public function getState(): string;
        public function isReady(): bool;
        public function getCheckedAt(): ?string;
    }

                                                  
    interface SoleEngineJobTicketInterface {
        public function wasAccepted(): bool;
        public function getJobId(): ?string;
        public function getError(): ?string;
    }

                                  
    interface SoleEngineReplyInterface {
        public function isPending(): bool;
        public function isSuccessful(): bool;
        public function getError(): ?string;
    }

                                      
    interface SoleEngineReplyStringInterface extends SoleEngineReplyInterface {
        public function getReply(): ?string;
    }

}

namespace SoleEngineWP {

                                                                                 
                                                                                   
                                                                                   
    const SOLE_ENGINE_ADMIN_MENU_SLUG = "sole-engine-wp-settings";

                                                                   
    interface Engine_LlmInterface extends \SoleEngineLLMInterface {}

                                                                        
    interface Engine_SemanticInterface extends \SoleEngineSemanticInterface {}

                                                                              
                                                                              
                                                                                  
    interface Engine_SemanticTimedInterface {
                                                                    
        public function submitWithAttemptTimeout(mixed $seconds, string $callerId, string $taskName, string $mainPayload, ?array $options = null): \SoleEngineJobTicketInterface;

                                                                  
        public function getResultWithAttemptTimeout(mixed $seconds, string $jobId): \SoleEngineReplyStringInterface;
    }

                                                                          
    interface Engine_InitialIndexingInterface {
        public function getInitialIndexingStatus(): Indexing_InitialStatusInterface;
    }

                                                                       
    interface Indexing_InitialStatusInterface {
        public function getState(): string;
        public function getStartedAt(): ?int;
        public function getFinishedAt(): ?int;
    }

                                                                              
    interface Indexing_InitialObservationInterface {
        public function status(): Indexing_InitialStatusInterface;
        public function activate(bool $networkWide): void;
        public function register(): void;
    }

                                                                                 
                                                                           
                                                                               
                              
      
                                                                               
                                                 
    interface SoleEngineSyncReplyInterface {
        public function isSuccessful(): bool;
        public function getReply(): ?string;
        public function getError(): ?string;
    }

                                                                              
                                                                                 
                                                                           
                                                                                
                                                    
    interface SoleEngineLLMSyncInterface {
        public function generate(string $callerId, string $taskName, string $mainPayload, ?array $options = null): SoleEngineSyncReplyInterface;
    }

                                                                           
    interface Engine_LlmSyncInterface extends SoleEngineLLMSyncInterface {}

                                       
    interface Core_PluginInterface {
        public function boot(): void;
    }

                                  
    interface Config_StoreInterface {
        public function getEndpoint(): ?string;
        public function getUserKey(): ?string;
        public function getTotalAttempts(): int;
        public function isSemanticEnabled(): bool;
        public function isCallerBlocked(string $callerId): bool;
    }

                                                                           
                                                                             
                                                                           
    enum Config_EndpointVerdict: string {
        case DEFAULT = "default";
        case VALID = "valid";
        case INVALID = "invalid";
    }

    interface Config_EndpointPolicyInterface {
        public function classify(mixed $value): Config_EndpointVerdict;
    }

                                        
    interface Config_FactoryInterface {
        public function makeStore(): Config_StoreInterface;
        public function makeEndpointPolicy(): Config_EndpointPolicyInterface;
    }

                                                                                  
                                                                                 
                                                                                   
                                                                            
                                                                                     
                                                                                    
                                                                                     
                                                 
    interface Config_WpAiInterface {
        public function getSyncTimeout(): int;
        public function isWpProviderEnabled(): bool;
        public function isFrontEndRenderAllowed(): bool;
    }

                                              
    interface Http_ResponseInterface {
        public function getStatus(): int;
        public function getBody(): string;
        public function getError(): ?string;
    }

                                    
    interface Http_ClientInterface {
        public function getJson(string $url): Http_ResponseInterface;
        public function postJson(string $url, array $payload): Http_ResponseInterface;
    }

                                                                         
    interface Http_NoRedirectClientInterface extends Http_ClientInterface {
        public function postJsonNoRedirect(string $url, array $payload): Http_ResponseInterface;
    }

                           
    interface Http_FactoryInterface {
        public function makeClient(int $timeoutSeconds): Http_ClientInterface;
    }

                                                          
    interface Routines_RoutineInterface {
        public function execute(): void;
    }

                                       
    interface Diagnostics_AccountReadingInterface {
        public function getStatus(): string;
        public function getQuota(): array;
        public function getCheckedAt(): string;
    }

                                                  
    interface Diagnostics_StoreInterface {
        public function recordSuccess(string $timestamp): void;
                                                               
        public function recordError(string $errorCode, string $context, string $timestamp): void;
        public function getLastSuccess(): ?string;
        public function getLastError(): ?string;
        public function getLastErrorAt(): ?string;
                                                                      
        public function getErrorLog(): array;
        public function recordHealthStatus(string $status, string $timestamp): void;
                                                                            
                                              
        public function recordAccountReading(string $base, string $userKey, string $status, array $quota, string $checkedAt): void;
                                                                        
        public function getAccountReading(string $base, string $userKey): ?Diagnostics_AccountReadingInterface;
        public function getLastHealthStatus(): ?string;
        public function getLastHealthAt(): ?string;
        public function recordCallerCredits(string $callerId, float $credits): void;
                                                                       
        public function getCallerCredits(): array;
        public function resetCallerCredits(): void;
                                                                            
        public function recordCredentialEvidence(string $userKey, string $state, string $timestamp): void;
                                                                 
        public function getCredentialEvidence(string $userKey): ?array;
    }

                                     
    interface Diagnostics_FactoryInterface {
        public function makeStore(): Diagnostics_StoreInterface;
    }

                                                          
    interface Cache_StoreInterface {
        public function getJobIdForHash(string $hash): ?string;
        public function setJobIdForHash(string $hash, string $jobId, int $ttlSeconds): void;
        public function getHashForJobId(string $jobId): ?string;
        public function setHashForJobId(string $jobId, string $hash, int $ttlSeconds): void;
        public function getReplyForJob(string $jobId): ?array;
        public function setReplyForJob(string $jobId, array $reply, int $ttlSeconds): void;
        public function getSubmitErrorForHash(string $hash): ?string;
        public function setSubmitErrorForHash(string $hash, string $error, int $ttlSeconds): void;
    }

                               
    interface Cache_FactoryInterface {
        public function makeStore(): Cache_StoreInterface;
    }

                                                                                   
    interface Engine_SiteIdNormalizerInterface {
        public function normalize(string $rawUrl): string;
    }

    interface Engine_SiteIdentityReaderInterface {
        public function readPersistedHome(): ?string;
    }

                                                                           
                                                             
    interface Engine_SiteIdResolverInterface {
        public function resolve(string $requestDerivedFallback): string;
    }

                                                                               
                                                                            
                                                                               
                                                                             
    interface Engine_TransportInterface {
        public const ERROR_NETWORK = "network_error";
        public const ERROR_API_INVALID = "api_response_invalid";

                                                                              
                                                                                   
                                                                                                  
                           
                                                                                
                                                                             
                                                                                
                                                                              
        public function sendRequest(string $url, array $payload): array;

                                                                                 
                                                                               
        public function buildHash(string $task, string $payload, ?array $options, string $siteId, string $userKey, string $endpoint): string;

                                                                                   
        public function readErrorCode(array $decoded): ?string;

                                                                               
        public function buildErrorContext(string $phase, array $decoded): string;

                                                                                    
        public function readHomeUrl(): string;

                                                                                    
        public function recordSuccess(): void;
        public function recordError(string $code, string $context): void;
    }

                                                                            
    interface Indexing_BulkIndexerInterface {
        public const CRON_HOOK = "sole_engine_bulk_index_batch";

                                                         
        public function maybeSchedule(): void;
                                                               
        public function armIfWorkRequested(): void;
                                                                    
        public function reindexAll(): ?int;
                                                                              
        public function requeueAfterPurge(): bool;
                                                                              
        public function retryStopped(): bool;
                                               
        public function isBulkScheduled(): bool;
                                                    
        public function processBatch(): int;
                                                    
        public function anyReceiptSurvives(): bool;
                                                         
        public function countPendingPosts(): ?int;
                                                                       
        public function countDuePosts(): ?int;
                                                                                
        public function countWaitingPosts(): ?int;
                                                                          
        public function countStoppedPosts(): ?int;
                                                                          
        public function listStoppedPosts(int $limit): array;
                                                                         
        public function countOwedWithdrawals(): ?int;
                                                
        public function isCronStale(): bool;
                                            
        public function getLastBatchRun(): ?string;
    }

                                                                               
                 
    interface Indexing_ContentProcessorInterface {
                                       
        public function chunkPost(\WP_Post $post): array;
                                                     
        public function computeContentHash(\WP_Post $post): string;
    }

                                                                   
    interface Indexing_ControlReplyInterface {
                                                 
        public function isSuccessful(): bool;
                            
        public function payload(): array;
    }

                                                                              
                                          
    interface Indexing_FactoryInterface {
        public function makeInitialObservation(): Indexing_InitialObservationInterface;
                                
        public function makeBulkIndexer(): Indexing_BulkIndexerInterface;
                                 
        public function makeContentProcessor(): Indexing_ContentProcessorInterface;
                                                                   
        public function makeFieldMoveGuard(): Indexing_FieldMoveGuardInterface;
                                                  
        public function makeManualControls(): Indexing_ManualControlsInterface;
                                                      
        public function makePostLifecycle(): Indexing_PostLifecycleInterface;
                                                                   
        public function makeReindexPoller(): Indexing_ReindexPollerInterface;
                                                          
        public function makeSchedule(): Indexing_ScheduleInterface;
                                     
        public function makeSearchHitResolver(): Indexing_SearchHitResolverInterface;
                                                  
        public function makeSpacePoller(): Indexing_SpacePollerInterface;
        public function makeDailyReconciliation(): Indexing_DailyReconciliationInterface;
    }

                                                                              
              
    interface Indexing_FieldMoveGuardInterface {
                                                                         
        public function onPostSavedWhileDisabled(int $postId, ?\WP_Post $postBefore): void;
    }

                                                                 
    interface Indexing_ManualControlsInterface {
                                                              
        public function refuseWhileDisabled(): Indexing_ControlReplyInterface;
                          
        public function runBatch(): Indexing_ControlReplyInterface;
                                   
        public function readStatus(): Indexing_ControlReplyInterface;
                                         
        public function reindexEverything(): Indexing_ControlReplyInterface;
                                                          
        public function retryStopped(): Indexing_ControlReplyInterface;
    }

                                                                     
    interface Indexing_PostLifecycleInterface {
                                                              
        public function onSemanticEnabled(): void;
                                                       
        public function onWooProductSaved(int $postId): void;
                                                                
        public function onWooTaxonomyChanged(): void;
                                 
        public function onPostSaved(int $postId, \WP_Post $post, bool $update, ?\WP_Post $postBefore = null): void;
                                    
        public function onPostDeleted(int $postId): void;
                                      
        public function onStatusTransition(string $newStatus, string $oldStatus, \WP_Post $post): void;
    }

                                                                              
    interface Indexing_ReconciliationListInterface {
                                
        public function ids(): array;
        public function scope(): string;
    }

                                                                            
    interface Indexing_DailyReconciliationInterface {
                                           
        public function run(): void;
    }

                                                             
    interface Indexing_ReindexPollerInterface {
        public const CRON_HOOK = "sole_engine_reindex_poll";

                                                            
                                                                         
                                                                            
                                                  
        public function processPending(?Indexing_ReconciliationListInterface $list = null, bool $mayRemove = true): int;
                                                                          
        public function hasUnvisitedPending(): bool;
                                        
        public function getLastPoll(): ?string;
                                                                   
        public function maybeSchedule(): void;
    }

                                                 
    interface Indexing_ScheduleInterface {
                                                     
        public function seed(): void;
                                           
        public function stopAll(): void;
                                                         
        public function armOnRequest(): void;
    }

                                                                                
                                                                                   
                                                                                  
                                                                              
                                                                                
                                                                                 
                                                                
                                                                
                                                                                
                    
                                                                                 
                                                   
    interface Indexing_SearchHitResolverInterface {
        public const FIELD_PRODUCT_ATTRIBUTES = "product_attributes";
                                                                               
                                       
        public function isIndexable(\WP_Post $post): bool;
                                                     
        public function isProtected(\WP_Post $post): bool;
                                                                  
        public function isHitVersionCurrent(\WP_Post $post, string $version): bool;
                                                                       
        public function resolveAttributeHit(\WP_Post $post, string $version, int $chunkOrd): ?string;
        public function resolveChunkText(\WP_Post $post, string $field, int $chunkOrd): ?string;
    }

                                                              
    interface Indexing_SpacePollerInterface {
        public const CRON_HOOK = "sole_engine_space_poll";

                                                           
        public function processPoll(): int;
                                        
        public function getLastPoll(): ?string;
                                                  
        public function getSpaceIdentity(): ?string;
    }
}
